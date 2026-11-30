# S3 Setup — IView HEPL (Laravel)

## Overview

File storage behaviour is controlled by two `.env` flags:

| `AWS_AVAILABLE` | `LOCAL_BACKUP_REQUIRED_S3` | Mode | Where files are stored | File URLs |
|---|---|---|---|---|
| `0` | any | Local only | `public/` folder | `asset($path)` |
| `1` | `0` | Direct S3 | S3 only (no local write) | 6-day presigned URLs |
| `1` | `1` | S3 + local backup | Local disk **and** S3 | 6-day presigned URLs |

No code changes are needed to switch modes or environments — only `.env` values change.

---

## Architecture

```
File Upload (Controller)
        │
        └── FileHelper::handleUpload($tmpPath, $s3Key, $mimeType)
              │
              ├── [AWS_AVAILABLE=0]
              │     └── saveLocal() → public/$s3Key + project-root/$s3Key
              │
              ├── [AWS_AVAILABLE=1, LOCAL_BACKUP_REQUIRED_S3=0]
              │     └── S3Service::putObject() ← stream from tmp (no local write)
              │
              └── [AWS_AVAILABLE=1, LOCAL_BACKUP_REQUIRED_S3=1]
                    ├── saveLocal() → public/$s3Key + project-root/$s3Key
                    └── S3Service::putObject() ← stream from local copy

File View (Browser)
        │
        └── FileHelper::resolveUrl($path)
              ├── [AWS_AVAILABLE=0] → asset($path)
              └── [AWS_AVAILABLE=1] → S3Service::presignedUrl($path)  (6-day signed URL)
                    └── [file local-only] → auto-mirror to S3 first, then presign
```

---

## Key Files

| File | Role |
|------|------|
| `app/Services/S3Service.php` | Core S3 wrapper (upload, presign, download, exists, delete) |
| `app/Helpers/FileHelper.php` | Upload routing logic and URL resolution |
| `app/Http/Controllers/S3Controller.php` | HTTP endpoints for file URL, upload, presign, download |
| `app/Providers/MinioStorageServiceProvider.php` | Registers a `minio` Flysystem disk (optional) |
| `config/filesystems.php` | Defines `s3` and `minio` disk configs |

---

## Environment Variables

### Local Development (S3 off)
```env
AWS_AVAILABLE=0
LOCAL_BACKUP_REQUIRED_S3=0
AWS_S3_ENV=uat
AWS_APPLY_FOLDER_PREFIX=1

AWS_DEFAULT_REGION=ap-south-1
AWS_BUCKET=iview-portal
AWS_URL=https://iview-portal.s3.ap-south-1.amazonaws.com
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_ENDPOINT=

AWS_FOLDER_UAT=existing/uat/hepl
AWS_FOLDER_LIVE=existing/live/hepl

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_SESSION_TOKEN=
AWS_PROFILE=
AWS_CONFIG_FILE=
AWS_SHARED_CREDENTIALS_FILE=
```

### UAT Server (S3 on, UAT folder)
```env
AWS_AVAILABLE=1
LOCAL_BACKUP_REQUIRED_S3=0
AWS_S3_ENV=uat
AWS_APPLY_FOLDER_PREFIX=1

AWS_DEFAULT_REGION=ap-south-1
AWS_BUCKET=iview-portal
AWS_URL=https://iview-portal.s3.ap-south-1.amazonaws.com
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_ENDPOINT=

AWS_FOLDER_UAT=existing/uat/hepl
AWS_FOLDER_LIVE=existing/live/hepl

# Leave empty — IAM instance role / Roles Anywhere used automatically
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_SESSION_TOKEN=
AWS_PROFILE=
AWS_CONFIG_FILE=
AWS_SHARED_CREDENTIALS_FILE=
```

### LIVE Server (S3 on, LIVE folder)
```env
AWS_AVAILABLE=1
LOCAL_BACKUP_REQUIRED_S3=0
AWS_S3_ENV=live
AWS_APPLY_FOLDER_PREFIX=1

AWS_DEFAULT_REGION=ap-south-1
AWS_BUCKET=iview-portal
AWS_URL=https://iview-portal.s3.ap-south-1.amazonaws.com
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_ENDPOINT=

AWS_FOLDER_UAT=existing/uat/hepl
AWS_FOLDER_LIVE=existing/live/hepl

# Leave empty — IAM instance role / Roles Anywhere used automatically
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_SESSION_TOKEN=
AWS_PROFILE=
AWS_CONFIG_FILE=
AWS_SHARED_CREDENTIALS_FILE=
```

> The **only difference** between UAT and LIVE server `.env` is `AWS_S3_ENV=uat` vs `AWS_S3_ENV=live`.
> No code or config file changes are needed when deploying between environments.

---

## S3 Folder Structure in Bucket

```
iview-portal/
├── existing/
│   ├── uat/
│   │   └── hepl/
│   │       └── upload/
│   │           └── invoice_document/
│   │               └── 44/
│   │                   └── filename.pdf
│   └── live/
│       └── hepl/
│           └── upload/
│               └── invoice_document/
│                   └── 44/
│                       └── filename.pdf
```

DB stores only the relative key: `upload/invoice_document/44/filename.pdf`
`S3Service::formatKey()` prepends the active env folder automatically.

---

## S3Service

**File:** `app/Services/S3Service.php`

Wraps the AWS SDK `S3Client` directly (not Laravel's Storage facade).

### Key Methods

| Method | Description |
|--------|-------------|
| `activeEnv()` | Returns active env: `uat` or `live` from `AWS_S3_ENV` |
| `activeFolder()` | Returns active folder prefix for the current env |
| `formatKey($key)` | Prepends env folder to a relative DB key |
| `upload($file, $s3Key)` | Uploads a Laravel `UploadedFile` to S3 |
| `putObject($localPath, $s3Key)` | Uploads from an absolute local path |
| `putStream($stream, $s3Key)` | Uploads from a stream resource |
| `presignedUrl($s3Key)` | Returns a presigned GET URL valid for 6 days |
| `getObject($s3Key)` | Returns raw file body string from S3 |
| `getObjectResult($s3Key)` | Returns full AWS result (body + headers) |
| `existsOnS3($s3Key)` | Checks if a key exists via `HeadObject` |
| `deleteObject($s3Key)` | Deletes an object from S3 |
| `getClient()` | Returns the underlying `S3Client` instance |

### Credential Chain (priority order)

1. `AWS_ACCESS_KEY_ID` + `AWS_SECRET_ACCESS_KEY` (explicit keys)
2. `AWS_PROFILE` (named profile)
3. `AWS_CONFIG_FILE` / `AWS_SHARED_CREDENTIALS_FILE`
4. Common AWS file paths (`~/.aws/`, `/var/www/.aws/`, `/home/ubuntu/.aws/`, etc.)
5. `CredentialProvider::defaultProvider()` — IAM instance role on EC2 (automatic)

---

## FileHelper

**File:** `app/Helpers/FileHelper.php`

### `s3Enabled(): bool`
Returns `true` when `AWS_AVAILABLE=1`. Reads from `config()` — safe after `config:cache`.

### `localBackupRequired(): bool`
Returns `true` when `LOCAL_BACKUP_REQUIRED_S3=1`.

### `handleUpload(string $tmpPath, string $s3Key, string $mimeType = ''): array`

Unified upload entry point used by all controllers. Returns an array:

```php
[
    'success' => true,
    'storage' => 's3',           // or 'local'
    'url'     => 'https://...',  // S3 object URL or asset() URL
    's3_key'  => 'existing/uat/hepl/upload/invoice_document/44/file.pdf',
    'path'    => 'upload/invoice_document/44/file.pdf',  // relative DB key
]
```

**Usage in a controller:**
```php
$tmpPath  = $request->file('document')->getRealPath();
$s3Key    = 'upload/invoice_document/' . $employeeId . '/' . $filename;
$mimeType = $request->file('document')->getMimeType();

$result = FileHelper::handleUpload($tmpPath, $s3Key, $mimeType);

// Store $result['path'] in the database (always the relative key)
```

### `resolveUrl(string $path): string`
Converts a stored relative path to a viewable URL:
- Local → `asset($path)`
- S3 → 6-day presigned URL
- If file is local-only and S3 is enabled → auto-mirrors to S3, then presigns
- Falls back to `asset($path)` on error (logged)

### `mirrorToS3(string $localAbsPath, string $s3Key): array`
Uploads an already-saved local file to S3. Returns same array structure as `handleUpload()`.
If `LOCAL_BACKUP_REQUIRED_S3=0` and upload is verified, local file is deleted.

### `deleteLocalAndS3(string $relativeKey): void`
Deletes from both local roots (`public/` and project-root `upload/`) and from S3.

### `findLocalFile(string $relativeKey): ?string`
Checks both `public_path()` and `base_path()` — returns first existing absolute path or `null`.

---

## S3Controller Endpoints

**File:** `app/Http/Controllers/S3Controller.php`

| Method | Route | Description |
|--------|-------|-------------|
| `GET` | `/file-url?path=` | Resolves a path to a local or presigned URL |
| `POST` | `/s3/upload` | Uploads a file directly to S3 (`file` + `s3_key` fields) |
| `GET` | `/s3/presigned-url?s3_key=` | Returns a 6-day presigned URL for an S3 key |
| `GET` | `/s3/download?path=` | Streams/downloads a file from S3 or local disk |

---

## Filesystem Config

**File:** `config/filesystems.php`

```php
's3' => [
    'driver'                  => 's3',
    'available'               => env('AWS_AVAILABLE', 0),
    'env'                     => strtolower((string) env('AWS_S3_ENV', 'live')),
    'key'                     => env('AWS_ACCESS_KEY_ID'),
    'secret'                  => env('AWS_SECRET_ACCESS_KEY'),
    'token'                   => env('AWS_SESSION_TOKEN'),
    'region'                  => env('AWS_DEFAULT_REGION', 'ap-south-1'),
    'bucket'                  => env('AWS_BUCKET', 'iview-portal'),
    'folder_uat'              => env('AWS_FOLDER_UAT', 'existing/uat/hepl'),
    'folder_live'             => env('AWS_FOLDER_LIVE', 'existing/live/hepl'),
    'apply_folder_prefix'     => env('AWS_APPLY_FOLDER_PREFIX', null),
    'url'                     => env('AWS_URL'),
    'endpoint'                => env('AWS_ENDPOINT'),
    'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
    'profile'                 => env('AWS_PROFILE'),
    'config_file'             => env('AWS_CONFIG_FILE'),
    'credentials_file'        => env('AWS_SHARED_CREDENTIALS_FILE'),
],
```

---

## IAM Permissions Required (AWS)

The IAM role attached to the EC2 instance must have:

```json
{
  "Effect": "Allow",
  "Action": [
    "s3:PutObject",
    "s3:GetObject",
    "s3:HeadObject",
    "s3:DeleteObject"
  ],
  "Resource": "arn:aws:s3:::iview-portal/*"
}
```

---

## Quick Environment Switch Reference

| Variable | Local Dev | UAT Server | LIVE Server |
|----------|-----------|------------|-------------|
| `AWS_AVAILABLE` | `0` | `1` | `1` |
| `AWS_S3_ENV` | `uat` | `uat` | `live` |
| `AWS_APPLY_FOLDER_PREFIX` | `1` | `1` | `1` |
| `LOCAL_BACKUP_REQUIRED_S3` | `0` | `0` | `0` |
| `AWS_FOLDER_UAT` | `existing/uat/hepl` | `existing/uat/hepl` | `existing/uat/hepl` |
| `AWS_FOLDER_LIVE` | `existing/live/hepl` | `existing/live/hepl` | `existing/live/hepl` |
| `AWS_ACCESS_KEY_ID` | _(empty)_ | _(empty — IAM role)_ | _(empty — IAM role)_ |
