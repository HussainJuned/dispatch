<?php

/*
 * Dispatch's own settings. Each can be overridden in .env.
 */
return [
    // The newspaper's name, shown in the header, page titles and emails.
    'site_name' => env('DISPATCH_SITE_NAME', 'The Daily Ledger'),

    // One line under the name, used as the default page description.
    'tagline' => env('DISPATCH_TAGLINE', 'Independent news, clearly told.'),

    // Ask search engines not to list the site. On by default: the demo paper's news is invented,
    // and invented news should not turn up in search results. A real paper sets this to false.
    'noindex' => (bool) env('DISPATCH_NOINDEX', true),

    // Where the contact form's messages go (MAIL_FROM_ADDRESS when empty).
    'contact_email' => env('DISPATCH_CONTACT_EMAIL'),

    // The credit in the paper's footer. Set DISPATCH_DEVELOPER_NAME to empty to hide it.
    'developer' => env('DISPATCH_DEVELOPER_NAME', 'Amdad Hussain Juned') ? [
        'name' => env('DISPATCH_DEVELOPER_NAME', 'Amdad Hussain Juned'),
        'url' => env('DISPATCH_DEVELOPER_URL', 'https://hussainjuned.com'),
        'links' => [
            'GitHub' => 'https://github.com/HussainJuned/dispatch',
            'LinkedIn' => 'https://www.linkedin.com/in/hussain-juned',
        ],
    ] : null,

    // Largest photo upload, in kilobytes.
    'max_upload_kb' => (int) env('DISPATCH_MAX_UPLOAD_KB', 5120),

    /*
     * The public "try the admin" demo: a shared login shown on the login page, limits on what it
     * can do, and a nightly reset of all content (php artisan dispatch:reset-demo). Off unless
     * DISPATCH_DEMO=true.
     */
    'demo' => [
        'enabled' => (bool) env('DISPATCH_DEMO', false),
        'email' => env('DISPATCH_DEMO_EMAIL', 'demo@dispatch.test'),
        'password' => env('DISPATCH_DEMO_PASSWORD', 'try-dispatch'),
        // Largest photo the demo account may upload, in kilobytes.
        'max_upload_kb' => (int) env('DISPATCH_DEMO_MAX_UPLOAD_KB', 2048),
        // When the nightly reset runs (server time), see routes/console.php.
        'reset_at' => env('DISPATCH_DEMO_RESET_AT', '03:00'),
    ],
];
