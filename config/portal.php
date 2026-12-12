<?php

/*
| Portal settings. BUILD_SHA and BUILD_TIME are written into the server's
| .env by the GitHub Actions deploy job, so every page footer and the
| /health endpoint show exactly which commit is live (Item 2d / 5b).
*/

return [
    'name' => env('APP_NAME', 'Quantum Portal'),
    'organisation' => env('PORTAL_ORGANISATION', 'Pearl Community Organisation'),
    'version' => env('APP_VERSION', '1.0.0'),
    'build_sha' => env('BUILD_SHA', 'local'),
    'build_time' => env('BUILD_TIME'),
    'resources_disk' => env('RESOURCES_DISK', 'local'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@portal.test'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'categories' => ['General', 'Academic', 'Events', 'Maintenance', 'Urgent'],
    'document_types' => ['Policy', 'Form', 'Guide', 'Report', 'Other'],
];
