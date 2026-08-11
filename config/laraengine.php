<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Product Name
    |--------------------------------------------------------------------------
    |
    | Used everywhere the product name appears in the UI: page titles, meta
    | tags, and the nav/footer. Defaults to APP_NAME so most installs only
    | need one env var.
    |
    */

    'app_name' => env('LARAENGINE_APP_NAME') ?: env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Public Domain
    |--------------------------------------------------------------------------
    |
    | Used in structured data (JSON-LD) and copy that mentions the site's
    | public domain. Does not affect routing.
    |
    */

    'domain' => env('LARAENGINE_DOMAIN', 'example.com'),

];
