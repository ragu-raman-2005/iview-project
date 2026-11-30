<?php

namespace App\Helpers;

use App\Services\S3Service;
use Illuminate\Support\Facades\Log;

class FileHelper
{
    public static function s3Enabled(): bool
    {
        return (int) config('filesystems.disks.s3.available', env('AWS_AVAILABLE', 0)) === 1;
    }

    public static function localBackupRequired(): bool
    {
        return (bool) env('LOCAL_BACKUP_REQUIRED_S3', 0);
    }

    public static function s3Env(): string
    {
        return S3Service::activeEnv();
    }

    public static function s3Folder(): string
    {
        return S3Service::activeFolder();
    }

    /**
     * Normalize a relative storage key (DB path).
     */
    public static function normalizeKey(string $path): string
    {
        return ltrim(str_replace('\\', '/', $path), '/');
    }

    /**
     * Turn a DB path or app-server URL into the relative key stored on S3.
     * https://host/.../public/pbmpofolder/1.pdf → pbmpofolder/1.pdf
     */
    public static function toRelativeKey(string $path): string
    {
        $path = trim($path);
        if (preg_match('#^https?://#i', $path)) {
            $path = (string) parse_url($path, PHP_URL_PATH);
        }

        $path = self::normalizeKey($path);
        $path = preg_replace('#^index\.php/#i', '', $path);

        if (preg_match('#(?:^|/)((?:upload|pbmpofolder|quotation|nonquotefolder)/.+)$#i', $path, $matches)) {
            return $matches[1];
        }

        return $path;
    }

    /**
     * Both local roots used by this project:
     *  1) public/upload/...   (web-accessible)
     *  2) project-root/upload/... (CWD-relative legacy)
     *
     * @return array<int, string>
     */
    public static function localCandidates(string $relativeKey): array
    {
        $relativeKey = self::normalizeKey($relativeKey);

        return array_values(array_unique([
            public_path($relativeKey),
            base_path($relativeKey),
        ]));
    }

    /**
     * First existing local file for a relative key (public, then project root).
     */
    public static function findLocalFile(string $relativeKey): ?string
    {
        foreach (self::localCandidates($relativeKey) as $abs) {
            if (is_file($abs)) {
                return $abs;
            }
        }

        return null;
    }

    /**
     * Permanent S3 object URL (not presigned) for document_url storage.
     */
    public static function s3ObjectUrl(string $s3Key): string
    {
        $key  = self::normalizeKey($s3Key);
        $base = rtrim((string) (config('filesystems.disks.s3.url') ?: env('AWS_URL', '')), '/');

        if ($base === '') {
            $bucket = config('filesystems.disks.s3.bucket') ?: env('AWS_BUCKET', 'iview-portal');
            $region = config('filesystems.disks.s3.region') ?: env('AWS_DEFAULT_REGION', 'ap-south-1');
            $base   = "https://{$bucket}.s3.{$region}.amazonaws.com";
        }

        return $base . '/' . $key;
    }

    /**
     * Public server URL for a relative path under public/.
     */
    public static function localPublicUrl(string $relativePath): string
    {
        $relativePath = self::normalizeKey($relativePath);

        try {
            return asset($relativePath);
        } catch (\Throwable $e) {
            return rtrim((string) config('app.url'), '/') . '/' . $relativePath;
        }
    }

    /**
     * Save file into BOTH local upload roots so public/ and project-root stay in sync.
     */
    public static function saveLocal(string $tmpPath, string $relativeKey): bool
    {
        $relativeKey  = self::normalizeKey($relativeKey);
        $ok           = false;
        $sourceForCopy = null;

        foreach (self::localCandidates($relativeKey) as $index => $dest) {
            @mkdir(dirname($dest), 0755, true);

            if ($index === 0) {
                if (is_uploaded_file($tmpPath)) {
                    $ok = move_uploaded_file($tmpPath, $dest) || copy($tmpPath, $dest);
                } else {
                    $ok = copy($tmpPath, $dest);
                }
                if ($ok && is_file($dest)) {
                    $sourceForCopy = $dest;
                }
            } elseif ($sourceForCopy && is_file($sourceForCopy)) {
                @copy($sourceForCopy, $dest);
            } elseif (is_file($tmpPath)) {
                @copy($tmpPath, $dest);
            }
        }

        return $ok || self::findLocalFile($relativeKey) !== null;
    }

    /**
     * Delete a relative key from both local roots.
     */
    public static function deleteLocal(string $relativeKey): void
    {
        foreach (self::localCandidates($relativeKey) as $abs) {
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
    }

    /**
     * Delete local copies (both folders) and S3 object when enabled.
     */
    public static function deleteLocalAndS3(string $relativeKey): void
    {
        $relativeKey = self::normalizeKey($relativeKey);
        self::deleteLocal($relativeKey);

        if (!self::s3Enabled()) {
            return;
        }

        try {
            (new S3Service())->deleteObject($relativeKey);
        } catch (\Exception $e) {
            Log::error('S3 delete failed [' . self::s3Env() . ']: ' . $e->getMessage(), [
                'db_key' => $relativeKey,
            ]);
        }
    }

    /**
     * Move an UploadedFile into public/{dir}/{fileName}, then upload that path to S3.
     * Use this instead of move() + handleUpload(getRealPath()) — getRealPath() is empty after move.
     *
     * @param  \Illuminate\Http\UploadedFile  $uploadedFile
     * @return array{success:bool,storage:string,url:string,s3_key:?string,path:string}
     */
    public static function storeMovedUpload($uploadedFile, string $publicDir, string $fileName): array
    {
        $publicDir   = trim(str_replace('\\', '/', $publicDir), '/');
        $relativeKey = self::normalizeKey($publicDir . '/' . $fileName);
        $absDir      = public_path($publicDir);

        if (!is_dir($absDir)) {
            mkdir($absDir, 0755, true);
        }

        $mimeType = method_exists($uploadedFile, 'getMimeType')
            ? (string) $uploadedFile->getMimeType()
            : '';

        $uploadedFile->move($absDir, $fileName);

        return self::handleUpload(
            $absDir . DIRECTORY_SEPARATOR . $fileName,
            $relativeKey,
            $mimeType
        );
    }

    /**
     * Upload file: prefer S3; on failure save to both local upload folders.
     *
     * @return array{success:bool,storage:string,url:string,s3_key:?string,path:string}
     */
    public static function handleUpload(string $tmpPath, string $s3Key, string $mimeType = ''): array
    {
        $relativeKey = self::normalizeKey($s3Key);
        $localUrl    = self::localPublicUrl($relativeKey);

        if (!self::s3Enabled()) {
            self::saveLocal($tmpPath, $relativeKey);
            return [
                'success' => true,
                'storage' => 'local',
                'url'     => $localUrl,
                's3_key'  => null,
                'path'    => $relativeKey,
            ];
        }

        $streamPath = $tmpPath;
        if (self::localBackupRequired()) {
            self::saveLocal($tmpPath, $relativeKey);
            $streamPath = self::findLocalFile($relativeKey) ?: public_path($relativeKey);
        }

        try {
            $s3 = new S3Service();

            Log::info('S3 upload attempt', [
                'env'          => $s3->getEnv(),
                'folder'       => $s3->getFolder(),
                'bucket'       => $s3->getBucket(),
                'db_key'       => $relativeKey,
                'stream_path'  => $streamPath,
                'file_exists'  => file_exists($streamPath),
                'file_size'    => file_exists($streamPath) ? filesize($streamPath) : 0,
                'mime'         => $mimeType ?: 'auto-detect',
                'formatted_key'=> $s3->formatKey($relativeKey),
            ]);

            $finalKey = $s3->putObject($streamPath, $relativeKey, $mimeType);
            $s3Url    = self::s3ObjectUrl($finalKey);

            Log::info('S3 upload OK', [
                'env'    => $s3->getEnv(),
                'folder' => $s3->getFolder(),
                'db_key' => $relativeKey,
                's3_key' => $finalKey,
                'url'    => $s3Url,
            ]);

            if (!self::localBackupRequired()) {
                self::deleteLocal($relativeKey);
            }

            return [
                'success' => true,
                'storage' => 's3',
                'url'     => $s3Url,
                's3_key'  => $finalKey,
                'path'    => $relativeKey,
            ];
        } catch (\Exception $e) {
            Log::error('S3 upload failed, falling back to local [' . self::s3Env() . ']', [
                'db_key'        => $relativeKey,
                'stream_path'   => $streamPath,
                'file_exists'   => file_exists($streamPath),
                'error'         => $e->getMessage(),
                'error_class'   => get_class($e),
                'trace'         => $e->getTraceAsString(),
            ]);

            if (!self::findLocalFile($relativeKey)) {
                self::saveLocal($streamPath, $relativeKey);
            } else {
                self::saveLocal(self::findLocalFile($relativeKey), $relativeKey);
            }

            return [
                'success' => true,
                'storage' => 'local',
                'url'     => $localUrl,
                's3_key'  => null,
                'path'    => $relativeKey,
            ];
        }
    }

    /**
     * Resolve view URL from relative DB path.
     * Supports files living in public/upload or project-root/upload.
     */
    public static function resolveUrl(string $path): string
    {
        if ($path === '' || $path === null) {
            return '';
        }

        if (preg_match('#^https?://#i', $path) && stripos($path, 'amazonaws.com') !== false) {
            if (self::s3Enabled()) {
                try {
                    $key = parse_url($path, PHP_URL_PATH);
                    $key = ltrim((string) $key, '/');
                    return (new S3Service())->presignedUrl($key, '+6 days');
                } catch (\Exception $e) {
                    Log::error('S3 presign from document_url failed: ' . $e->getMessage());
                    return $path;
                }
            }
            return $path;
        }

        $relativeKey = self::toRelativeKey($path);

        if (self::s3Enabled()) {
            try {
                $s3 = new S3Service();
                if ($s3->existsOnS3($relativeKey)) {
                    return $s3->presignedUrl($relativeKey);
                }

                // Local-only file in either upload folder → push to S3 then presign
                $local = self::findLocalFile($relativeKey);
                if ($local) {
                    $mirror = self::mirrorToS3($local, $relativeKey);
                    if ($mirror['storage'] === 's3') {
                        return $s3->presignedUrl($relativeKey);
                    }
                }

                return $s3->presignedUrl($relativeKey);
            } catch (\Exception $e) {
                Log::error('S3 presign failed [' . self::s3Env() . ']: ' . $e->getMessage());
            }
        }

        // Local view: public path uses asset(); project-root-only files use download route
        if (is_file(public_path($relativeKey))) {
            return asset($relativeKey);
        }

        if (is_file(base_path($relativeKey))) {
            return url('/s3/download?path=' . rawurlencode($relativeKey));
        }

        return asset($relativeKey);
    }

    /**
     * Mirror a local absolute file (from either upload root) to S3.
     *
     * @return array{success:bool,storage:string,url:string,s3_key:?string,path:string}
     */
    public static function mirrorToS3(string $localAbsPath, string $s3Key): array
    {
        $relativeKey = self::normalizeKey($s3Key);
        $localUrl    = self::localPublicUrl($relativeKey);

        if (!is_file($localAbsPath)) {
            $found = self::findLocalFile($relativeKey);
            if ($found) {
                $localAbsPath = $found;
            }
        }

        if (!self::s3Enabled()) {
            return [
                'success' => true,
                'storage' => 'local',
                'url'     => $localUrl,
                's3_key'  => null,
                'path'    => $relativeKey,
            ];
        }

        if (!is_file($localAbsPath)) {
            Log::error('S3 mirror skipped; local file missing in both public/ and project-root upload', [
                'db_key' => $relativeKey,
            ]);
            return [
                'success' => false,
                'storage' => 'local',
                'url'     => $localUrl,
                's3_key'  => null,
                'path'    => $relativeKey,
            ];
        }

        try {
            $s3 = new S3Service();

            Log::info('S3 mirror attempt', [
                'env'           => $s3->getEnv(),
                'folder'        => $s3->getFolder(),
                'bucket'        => $s3->getBucket(),
                'db_key'        => $relativeKey,
                'local_path'    => $localAbsPath,
                'file_exists'   => file_exists($localAbsPath),
                'file_size'     => file_exists($localAbsPath) ? filesize($localAbsPath) : 0,
                'formatted_key' => $s3->formatKey($relativeKey),
            ]);

            $finalKey = $s3->putObject($localAbsPath, $relativeKey);
            $s3Url    = self::s3ObjectUrl($finalKey);

            Log::info('S3 mirror OK', [
                'env'    => $s3->getEnv(),
                'db_key' => $relativeKey,
                's3_key' => $finalKey,
                'source' => $localAbsPath,
                'url'    => $s3Url,
            ]);

            if (!self::localBackupRequired() && $s3->existsOnS3($relativeKey)) {
                self::deleteLocal($relativeKey);
            }

            return [
                'success' => true,
                'storage' => 's3',
                'url'     => $s3Url,
                's3_key'  => $finalKey,
                'path'    => $relativeKey,
            ];
        } catch (\Exception $e) {
            Log::error('S3 mirror failed, keeping local [' . self::s3Env() . ']', [
                'db_key'      => $relativeKey,
                'local_path'  => $localAbsPath,
                'file_exists' => file_exists($localAbsPath),
                'error'       => $e->getMessage(),
                'error_class' => get_class($e),
                'trace'       => $e->getTraceAsString(),
            ]);

            self::saveLocal($localAbsPath, $relativeKey);

            return [
                'success' => true,
                'storage' => 'local',
                'url'     => $localUrl,
                's3_key'  => null,
                'path'    => $relativeKey,
            ];
        }
    }
}
