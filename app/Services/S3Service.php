<?php

namespace App\Services;

use Aws\S3\S3Client;
use Aws\Credentials\CredentialProvider;
use Aws\Credentials\Credentials;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\UploadedFile;
use Exception;

class S3Service
{
    protected $client;
    protected $bucket;
    protected $folder;
    protected $s3Env;
    protected $applyFolderPrefix;

    public function __construct()
    {
        $this->bucket            = config('filesystems.disks.s3.bucket') ?: env('AWS_BUCKET', 'iview-portal');
        $this->s3Env             = self::activeEnv();
        $this->folder            = self::activeFolder($this->s3Env);
        $this->applyFolderPrefix = self::shouldApplyFolderPrefix($this->s3Env, $this->folder);

        // Always prefix under existing/{uat|live}/hepl (never bucket-root /upload)
        if ($this->s3Env === 'uat') {
            if ($this->folder === '') {
                $this->folder = 'existing/uat/hepl';
            }
            $this->applyFolderPrefix = true;
        } elseif ($this->s3Env === 'live') {
            if ($this->folder === '') {
                $this->folder = 'existing/live/hepl';
            }
            $this->applyFolderPrefix = true;
        }

        $config = [
            'region'                  => config('filesystems.disks.s3.region') ?: env('AWS_DEFAULT_REGION', 'ap-south-1'),
            'version'                 => 'latest',
            'use_path_style_endpoint' => (bool) (config('filesystems.disks.s3.use_path_style_endpoint') ?? env('AWS_USE_PATH_STYLE_ENDPOINT', false)),
        ];

        $config['credentials'] = $this->buildCredentialProvider();

        $endpoint = config('filesystems.disks.s3.endpoint') ?: env('AWS_ENDPOINT');
        if (!empty($endpoint)) {
            $config['endpoint'] = $endpoint;
        }

        $this->client = new S3Client($config);
    }

    /**
     * Read process / .env value even when Laravel config is cached
     * (env() returns null outside config files after config:cache).
     */
    public static function rawEnv(string $key, $default = null)
    {
        $fromGetenv = getenv($key);
        if ($fromGetenv !== false && $fromGetenv !== '') {
            return $fromGetenv;
        }

        if (isset($_ENV[$key]) && $_ENV[$key] !== '' && $_ENV[$key] !== null) {
            return $_ENV[$key];
        }

        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '' && $_SERVER[$key] !== null) {
            return $_SERVER[$key];
        }

        $fromHelper = env($key);
        if ($fromHelper !== null && $fromHelper !== '') {
            return $fromHelper;
        }

        return $default;
    }

    /**
     * Active S3 environment from AWS_S3_ENV: uat | live
     */
    public static function activeEnv(): string
    {
        $env = strtolower((string) (
            config('filesystems.disks.s3.env')
            ?: self::rawEnv('AWS_S3_ENV', 'live')
        ));

        return in_array($env, ['uat', 'live'], true) ? $env : 'live';
    }

    /**
     * Folder prefix for the active (or given) environment.
     */
    public static function activeFolder(?string $s3Env = null): string
    {
        $s3Env = $s3Env ?: self::activeEnv();

        if ($s3Env === 'uat') {
            return trim((string) (
                config('filesystems.disks.s3.folder_uat')
                ?: self::rawEnv('AWS_FOLDER_UAT', 'existing/uat/hepl')
            ), '/');
        }

        $live = config('filesystems.disks.s3.folder_live');
        if ($live === null || $live === '') {
            $live = self::rawEnv('AWS_FOLDER_LIVE', 'existing/live/hepl');
        }

        return trim((string) $live, '/');
    }

    /**
     * Folder used when applying the prefix (never empty on uat/live).
     */
    public static function prefixFolder(?string $s3Env = null): string
    {
        $folder = self::activeFolder($s3Env);
        if ($folder !== '') {
            return $folder;
        }

        $s3Env = $s3Env ?: self::activeEnv();
        return $s3Env === 'uat' ? 'existing/uat/hepl' : 'existing/live/hepl';
    }

    /**
     * Whether to prefix AWS_FOLDER_* onto keys.
     * UAT / LIVE: on by default (existing/{env}/hepl).
     * Override with AWS_APPLY_FOLDER_PREFIX=0|1.
     */
    public static function shouldApplyFolderPrefix(?string $s3Env = null, ?string $folder = null): bool
    {
        $flag = config('filesystems.disks.s3.apply_folder_prefix');
        if ($flag === null || $flag === '') {
            $flag = self::rawEnv('AWS_APPLY_FOLDER_PREFIX');
        }

        if ($flag !== null && $flag !== '') {
            return (int) $flag === 1;
        }

        $s3Env = $s3Env ?: self::activeEnv();
        $folder = $folder !== null ? $folder : self::activeFolder($s3Env);

        if (in_array($s3Env, ['uat', 'live'], true)) {
            return true;
        }

        return $folder !== '';
    }

    public function getEnv(): string
    {
        return $this->s3Env;
    }

    public function getFolder(): string
    {
        return $this->folder;
    }

    public function getBucket(): string
    {
        return $this->bucket;
    }

    public function appliesFolderPrefix(): bool
    {
        return $this->applyFolderPrefix;
    }

    /**
     * Credential chain: explicit keys → profile → config file → instance role.
     */
    public function buildCredentialProvider(): callable
    {
        $key    = config('filesystems.disks.s3.key') ?: env('AWS_ACCESS_KEY_ID');
        $secret = config('filesystems.disks.s3.secret') ?: env('AWS_SECRET_ACCESS_KEY');
        $token  = config('filesystems.disks.s3.token') ?: env('AWS_SESSION_TOKEN');

        if (!empty($key) && !empty($secret)) {
            return function () use ($key, $secret, $token) {
                return Create::promiseFor(new Credentials($key, $secret, $token));
            };
        }

        $profile = config('filesystems.disks.s3.profile') ?: env('AWS_PROFILE');
        if (!empty($profile)) {
            putenv('AWS_PROFILE=' . $profile);
            $_ENV['AWS_PROFILE']    = $profile;
            $_SERVER['AWS_PROFILE'] = $profile;
        }

        $configFile = config('filesystems.disks.s3.config_file') ?: env('AWS_CONFIG_FILE');
        if (!empty($configFile)) {
            putenv('AWS_CONFIG_FILE=' . $configFile);
            $_ENV['AWS_CONFIG_FILE']    = $configFile;
            $_SERVER['AWS_CONFIG_FILE'] = $configFile;
        }

        $credsFile = config('filesystems.disks.s3.credentials_file') ?: env('AWS_SHARED_CREDENTIALS_FILE');
        if (!empty($credsFile)) {
            putenv('AWS_SHARED_CREDENTIALS_FILE=' . $credsFile);
            $_ENV['AWS_SHARED_CREDENTIALS_FILE']    = $credsFile;
            $_SERVER['AWS_SHARED_CREDENTIALS_FILE'] = $credsFile;
        }

        self::autoConfigureAwsEnvironment();

        $chain = [CredentialProvider::defaultProvider()];

        foreach (self::getCandidateAwsFiles() as $candidate) {
            if (@is_readable($candidate)) {
                $data = @\Aws\parse_ini_file($candidate, true, INI_SCANNER_RAW);
                if (is_array($data)) {
                    foreach ($data as $sectionName => $sectionProps) {
                        $cleanName = str_replace('profile ', '', $sectionName);
                        if (isset($sectionProps['credential_process'])) {
                            $chain[] = CredentialProvider::process($sectionName, $candidate);
                            $chain[] = CredentialProvider::process($cleanName, $candidate);
                        }
                        if (isset($sectionProps['aws_access_key_id'])) {
                            $chain[] = CredentialProvider::ini($sectionName, $candidate);
                            $chain[] = CredentialProvider::ini($cleanName, $candidate);
                        }
                    }
                }
            }
        }

        return CredentialProvider::memoize(
            call_user_func_array([CredentialProvider::class, 'chain'], $chain)
        );
    }

    public static function autoConfigureAwsEnvironment(): void
    {
        $currentConfig = getenv('AWS_CONFIG_FILE') ?: (getenv('HOME') ? rtrim(getenv('HOME'), '/\\') . '/.aws/config' : null);
        if (!$currentConfig || !@is_readable($currentConfig)) {
            foreach (self::getCandidateAwsFiles() as $f) {
                if (strpos($f, 'config') !== false && @is_readable($f)) {
                    putenv('AWS_CONFIG_FILE=' . $f);
                    $_ENV['AWS_CONFIG_FILE']    = $f;
                    $_SERVER['AWS_CONFIG_FILE'] = $f;
                    break;
                }
            }
        }

        $currentCreds = getenv('AWS_SHARED_CREDENTIALS_FILE') ?: (getenv('HOME') ? rtrim(getenv('HOME'), '/\\') . '/.aws/credentials' : null);
        if (!$currentCreds || !@is_readable($currentCreds)) {
            foreach (self::getCandidateAwsFiles() as $f) {
                if (strpos($f, 'credentials') !== false && @is_readable($f)) {
                    putenv('AWS_SHARED_CREDENTIALS_FILE=' . $f);
                    $_ENV['AWS_SHARED_CREDENTIALS_FILE']    = $f;
                    $_SERVER['AWS_SHARED_CREDENTIALS_FILE'] = $f;
                    break;
                }
            }
        }

        if (!getenv('AWS_PROFILE')) {
            $activeConfigFile = getenv('AWS_CONFIG_FILE');
            if ($activeConfigFile && @is_readable($activeConfigFile)) {
                $ini = @\Aws\parse_ini_file($activeConfigFile, true, INI_SCANNER_RAW);
                if (is_array($ini) && !isset($ini['default']) && !isset($ini['profile default'])) {
                    foreach ($ini as $sec => $props) {
                        if (isset($props['credential_process'])) {
                            $cleanProfile = str_replace('profile ', '', $sec);
                            putenv('AWS_PROFILE=' . $cleanProfile);
                            $_ENV['AWS_PROFILE']    = $cleanProfile;
                            $_SERVER['AWS_PROFILE'] = $cleanProfile;
                            break;
                        }
                    }
                }
            }
        }
    }

    public static function getCandidateAwsFiles(): array
    {
        $files = [];

        if ($sharedCreds = env('AWS_SHARED_CREDENTIALS_FILE', getenv('AWS_SHARED_CREDENTIALS_FILE'))) {
            $files[] = $sharedCreds;
        }
        if ($configFile = env('AWS_CONFIG_FILE', getenv('AWS_CONFIG_FILE'))) {
            $files[] = $configFile;
        }

        $home = getenv('HOME') ?: (getenv('USERPROFILE') ?: (getenv('HOMEDRIVE') && getenv('HOMEPATH') ? getenv('HOMEDRIVE') . getenv('HOMEPATH') : null));
        if ($home) {
            $files[] = rtrim($home, '/\\') . DIRECTORY_SEPARATOR . '.aws' . DIRECTORY_SEPARATOR . 'credentials';
            $files[] = rtrim($home, '/\\') . DIRECTORY_SEPARATOR . '.aws' . DIRECTORY_SEPARATOR . 'config';
        }

        $commonPaths = [
            base_path('.aws/credentials'),
            base_path('.aws/config'),
            '/var/www/.aws/credentials',
            '/var/www/.aws/config',
            '/etc/aws/credentials',
            '/etc/aws/config',
            '/home/ubuntu/.aws/credentials',
            '/home/ubuntu/.aws/config',
            '/home/ec2-user/.aws/credentials',
            '/home/ec2-user/.aws/config',
            '/root/.aws/credentials',
            '/root/.aws/config',
        ];

        foreach ($commonPaths as $p) {
            if (!in_array($p, $files)) {
                $files[] = $p;
            }
        }

        return $files;
    }

    public function getClient(): S3Client
    {
        return $this->client;
    }

    /**
     * Resolve the final S3 object key for the active environment.
     * DB keeps relative paths like upload/invoice_document/... ;
     * S3 object key becomes existing/uat/hepl/upload/invoice_document/...
     */
    public function formatKey(string $s3Key, ?bool $forceApplyFolder = null): string
    {
        $normalized = preg_replace('#/+#', '/', str_replace('\\', '/', $s3Key));
        $key = ltrim($normalized, '/');

        // Strip accidental absolute / public URL prefixes
        $key = preg_replace('#^https?://[^/]+/#i', '', $key);
        $bucketHost = 'iview-portal.s3.' . (config('filesystems.disks.s3.region') ?: 'ap-south-1') . '.amazonaws.com/';
        if (stripos($key, $bucketHost) === 0) {
            $key = substr($key, strlen($bucketHost));
        }

        $apply = $forceApplyFolder === null ? $this->applyFolderPrefix : $forceApplyFolder;
        if (!$apply) {
            return $key;
        }

        $folder = trim(preg_replace('#/+#', '/', str_replace('\\', '/', (string) $this->folder)), '/');
        if ($folder === '') {
            $folder = $this->s3Env === 'uat' ? 'existing/uat/hepl' : 'existing/live/hepl';
        }

        if ($folder !== '' && strpos($key, $folder . '/') !== 0 && $key !== $folder) {
            $key = $folder . '/' . $key;
        }

        return $key;
    }

    public function upload($file, string $s3Key): string
    {
        $key      = $this->formatKey($s3Key);
        $filePath = ($file instanceof UploadedFile) ? $file->getRealPath() : (string) $file;

        $params = [
            'Bucket'     => $this->bucket,
            'Key'        => $key,
            'SourceFile' => $filePath,
        ];

        if ($file instanceof UploadedFile) {
            $mimeType = $file->getClientMimeType();
            if ($mimeType) {
                $params['ContentType'] = $mimeType;
            }
        } elseif (file_exists($filePath)) {
            $mime = @mime_content_type($filePath);
            if ($mime) {
                $params['ContentType'] = $mime;
            }
        }

        $this->client->putObject($params);
        return $key;
    }

    /**
     * Upload by absolute local path (used by FileHelper::mirrorToS3 / handleUpload).
     */
    public function putObject(string $localAbsPath, string $s3Key, string $mimeType = ''): string
    {
        $key = $this->formatKey($s3Key);

        $params = [
            'Bucket'     => $this->bucket,
            'Key'        => $key,
            'SourceFile' => $localAbsPath,
        ];

        if ($mimeType !== '') {
            $params['ContentType'] = $mimeType;
        } elseif (file_exists($localAbsPath)) {
            $mime = @mime_content_type($localAbsPath);
            if ($mime) {
                $params['ContentType'] = $mime;
            }
        }

        $this->client->putObject($params);
        return $key;
    }

    public function putStream($stream, string $s3Key, string $mimeType = ''): string
    {
        $key = $this->formatKey($s3Key);

        $params = [
            'Bucket' => $this->bucket,
            'Key'    => $key,
            'Body'   => $stream,
        ];

        if ($mimeType !== '') {
            $params['ContentType'] = $mimeType;
        }

        $this->client->putObject($params);
        return $key;
    }

    public function presignedUrl(string $s3Key, string $expires = '+6 days', ?bool $forceApplyFolder = null): string
    {
        $key = $this->formatKey($s3Key, $forceApplyFolder);

        $cmd = $this->client->getCommand('GetObject', [
            'Bucket' => $this->bucket,
            'Key'    => $key,
        ]);

        $request = $this->client->createPresignedRequest($cmd, $expires);
        return (string) $request->getUri();
    }

    public function getObject(string $s3Key, ?bool $forceApplyFolder = null): string
    {
        $key = $this->formatKey($s3Key, $forceApplyFolder);

        $result = $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $key,
        ]);

        return (string) $result['Body'];
    }

    public function getObjectResult(string $s3Key, ?bool $forceApplyFolder = null)
    {
        $key = $this->formatKey($s3Key, $forceApplyFolder);

        return $this->client->getObject([
            'Bucket' => $this->bucket,
            'Key'    => $key,
        ]);
    }

    public function existsOnS3(string $s3Key, ?bool $forceApplyFolder = null): bool
    {
        $key = $this->formatKey($s3Key, $forceApplyFolder);

        try {
            $this->client->headObject([
                'Bucket' => $this->bucket,
                'Key'    => $key,
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteObject(string $s3Key, ?bool $forceApplyFolder = null): bool
    {
        $key = $this->formatKey($s3Key, $forceApplyFolder);

        try {
            $this->client->deleteObject([
                'Bucket' => $this->bucket,
                'Key'    => $key,
            ]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
