<?php

// Load Composer autoloader
require_once __DIR__ . '/vendor/autoload.php';

use LogNest\Laravel\LogNestClient;

echo "Starting manual checks for Laravel SDK...\n";

// Test client creation
$client = new LogNestClient('http://localhost:8000', 'LGN-dummy-key', 'local');
if (is_a($client, LogNestClient::class)) {
    echo "✅ LogNestClient loaded and instantiated successfully!\n";
} else {
    echo "❌ Failed to instantiate LogNestClient.\n";
    exit(1);
}

echo "✅ All syntax and loading checks PASSED!\n";
exit(0);
