<?php
// Demo app with Laravel's folder layout: every request writes to storage/logs/laravel.log
$log = __DIR__.'/../storage/logs/laravel.log';
$ok = @file_put_contents($log, '['.date('Y-m-d H:i:s').'] production.INFO: GET '.($_SERVER['REQUEST_URI'] ?? '/').PHP_EOL, FILE_APPEND);
if ($ok === false) {
    error_log('The stream or file "'.realpath(__DIR__.'/..').'/storage/logs/laravel.log" could not be opened in append mode: Failed to open stream: Permission denied');
    http_response_code(500);
    echo '<!doctype html><title>Server Error</title><body style="margin:0;height:100vh;display:flex;align-items:center;justify-content:center;font-family:sans-serif;color:#6b7280;background:#f7fafc"><span style="font-size:18px;padding-right:16px;border-right:1px solid #cbd5e0">500</span><span style="font-size:18px;padding-left:16px;text-transform:uppercase;letter-spacing:.05em">Server Error</span></body>';
    exit;
}
echo '<!doctype html><title>Demo Store</title><body style="margin:0;height:100vh;display:flex;align-items:center;justify-content:center;font-family:sans-serif;background:#f7fafc"><h1 style="color:#16a34a">Demo Store is live ✓</h1></body>';
