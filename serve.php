<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "=== Laravel Development Server ===\n";
echo "Starting at " . date('Y-m-d H:i:s') . "\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "URL: http://localhost:8000\n";
flush();
ob_flush();

define('LARAVEL_START', microtime(true));

try {
    require __DIR__.'/vendor/autoload.php';
    echo "✓ Autoload loaded\n";
    flush();
    ob_flush();
    
    $app = require_once __DIR__.'/bootstrap/app.php';
    echo "✓ App bootstrapped\n";
    flush();
    ob_flush();
    
    $kernel = $app->make(Illuminate\Foundation\Console\Kernel::class);
    echo "✓ Kernel created\n";
    echo "✓ Server is running. Press Ctrl+C to stop\n";
    flush();
    ob_flush();
    
    // Pass argv with serve command
    $argv = ['artisan', 'serve', '--host=127.0.0.1', '--port=8000'];
    $_SERVER['argv'] = $argv;
    
    $status = $kernel->handle(
        $input = new Symfony\Component\Console\Input\ArgvInput,
        $output = new Symfony\Component\Console\Output\ConsoleOutput(),
        null
    );
    
    $kernel->terminate($input, $status);
    exit($status);
    
} catch (Exception $e) {
    echo "\n❌ ERROR:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString();
    exit(1);
}
