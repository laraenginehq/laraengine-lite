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
    | The bare public hostname for this install (no scheme). Rendered in the
    | site footer today, and a single place to read from as you grow into
    | canonical URLs, sitemap generation, or transactional email templates.
    | Does not affect routing.
    |
    */

    'domain' => env('LARAENGINE_DOMAIN', 'example.com'),

];
