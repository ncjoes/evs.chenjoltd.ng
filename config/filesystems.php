<?php
declare(strict_types=1);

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

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3", "rackspace"
    |
    */

    'disks' => [

        'local' => $local = [
            'driver' => 'local',
            'root'   => storage_path('app'),
        ],

        'public' => [
            'driver'     => $driver = env('FILESYSTEM_DISK', 'local'),
            'root'       => env('FILESYSTEM_DISK') == 'local' ? storage_path('app/public') : 'public',
            'url'        => env('APP_URL') . '/storage',
            'visibility' => 'public',
        ],

        's3' => $s3 = [
            'driver'                  => 's3',
            'key'                     => env('AWS_ACCESS_KEY_ID'),
            'secret'                  => env('AWS_SECRET_ACCESS_KEY'),
            'region'                  => env('AWS_DEFAULT_REGION'),
            'bucket'                  => env('AWS_BUCKET'),
            'url'                     => env('AWS_URL'),
            'endpoint'                => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        ],

        'spaces' => $spaces = [
            'driver'   => 's3',
            'key'      => env('DO_SPACES_ACCESS_KEY_ID'),
            'secret'   => env('DO_SPACES_ACCESS_KEY_SECRET'),
            'region'   => env('DO_SPACES_DEFAULT_REGION'),
            'bucket'   => env('DO_SPACES_BUCKET'),
            'url'      => env('DO_SPACES_URL'),
            'endpoint' => env('DO_SPACES_ENDPOINT'),
        ],

        'local_media' => [
            'driver'     => $driver,
            'root'       => storage_path('app/public/media'),
            'url'        => env('APP_URL') . '/storage/media',
            'visibility' => 'public',
        ],

        'cloud_media' => array_merge($driver == 'spaces' ? $spaces : $s3, [
            'driver'     => 's3',
            'root'       => 'public/media',
            'visibility' => 'public',
        ]),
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
