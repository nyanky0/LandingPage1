<?php

/**
 * Vercel serverless entry point for Laravel 13.
 *
 * The Vercel filesystem is read-only at runtime, so we force
 * Laravel to use in-memory drivers and /tmp for compiled views.
 */

// ── Serverless-friendly configuration ──────────────────
$tmp = sys_get_temp_dir();

putenv('VIEW_COMPILED_PATH=' . $tmp . '/laravel-views');
putenv('CACHE_STORE=array');
putenv('SESSION_DRIVER=array');
putenv('LOG_CHANNEL=stderr');
putenv('APP_ENV=production');
putenv('APP_DEBUG=false');
putenv('DB_CONNECTION=sqlite');

if (!getenv('APP_KEY')) {
    putenv('APP_KEY=base64:iIhrUBmG8qkcUSI3+eW3NgHV2mBxA+nuI6GEsh/dVLI=');
}

// Ensure the compiled-views directory exists
if (!is_dir($tmp . '/laravel-views')) {
    @mkdir($tmp . '/laravel-views', 0777, true);
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$app->handleRequest(Illuminate\Http\Request::capture());
