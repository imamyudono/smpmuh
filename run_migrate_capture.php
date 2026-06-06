<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
try {
    $kernel->call('migrate');
} catch (\Exception $e) {
    file_put_contents('err.txt', $e->getMessage());
}
