<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
        ],

        /*
        |----------------------------------------------------------------------
        | S3 — dual UAT / LIVE configuration
        |----------------------------------------------------------------------
        | Switch with AWS_S3_ENV=uat|live in .env.
        | Active folder is selected from folder_uat / folder_live.
        | Both UAT and LIVE prefix keys under existing/{env}/hepl/.
        | Override with AWS_APPLY_FOLDER_PREFIX=0|1 if needed.
        */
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
        'minio' => [
            'driver' => 'minio',
            'key' => env('MINIO_KEY', 'admin'),
            'secret' => env('MINIO_SECRET', 'password'),
            'region' => 'us-east-1',
            'bucket' => env('MINIO_BUCKET','hsoft'),
            'endpoint' => env('MINIO_ENDPOINT','http://localhost:9000')
        ]

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
