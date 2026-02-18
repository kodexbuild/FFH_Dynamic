<?php

return [
    'pdf' => [
        'enabled' => true,
        'binary' => env('WKHTMLTOPDF_PATH', 'C:/wkhtmltopdf/bin/wkhtmltopdf.exe'),
        'timeout' => 3600,
        'options' => [
            'enable-local-file-access' => true,
            'print-media-type' => true,
        ],
        'env' => [],
    ],

    'image' => [
        'enabled' => true,
        'binary' => env('WKHTMLTOIMAGE_PATH', 'C:/wkhtmltopdf/bin/wkhtmltoimage.exe'),
        'timeout' => 3600,
        'options' => [],
        'env' => [],
    ],
];
