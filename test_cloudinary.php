<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $uploadedIconUrl = cloudinary()->uploadApi()->upload(__DIR__.'/public/favicon.ico', [
        'folder' => 'store-locator/icons'
    ])['secure_url'];
    echo "SUCCESS: " . $uploadedIconUrl;
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "FILE: " . $e->getFile() . "\n";
    echo "LINE: " . $e->getLine() . "\n";
}
