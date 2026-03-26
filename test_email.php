<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$status = \Illuminate\Support\Facades\Mail::raw('Test Email', function ($message) {
    $message->to('test@example.com')->subject('Test Email');
});

echo "Email configuration status: " . ($status ? "SUCCESS" : "FAILED") . "\n";
echo "Current mail config:\n";
echo "MAIL_MAILER: " . config('mail.mailer') . "\n";
echo "MAIL_HOST: " . config('mail.host') . "\n";
echo "MAIL_PORT: " . config('mail.port') . "\n";
echo "MAIL_USERNAME: " . config('mail.username') . "\n";
