<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// This file helps test if the database is properly configured

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Database Configuration Check ===\n\n";

// Check database configuration
$dbConnection = config('database.default');
echo "Database Connection: {$dbConnection}\n";
echo "Database File: " . config("database.connections.{$dbConnection}.database") . "\n\n";

// Test database connection
try {
    DB::connection()->getPdo();
    echo "✓ Database connection successful\n\n";
} catch (\Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Check if products table exists
if (Schema::hasTable('products')) {
    echo "✓ Products table exists\n";
    $count = DB::table('products')->count();
    echo "  - Product count: {$count}\n";
} else {
    echo "✗ Products table does NOT exist\n";
    echo "  - Running migrations...\n\n";
    system('php artisan migrate');
    echo "\n";
    if (Schema::hasTable('products')) {
        echo "✓ Products table created successfully\n";
    } else {
        echo "✗ Failed to create products table\n";
        exit(1);
    }
}

// Check storage link
if (is_link(public_path('storage'))) {
    echo "✓ Storage link exists\n";
} else {
    echo "✗ Storage link does NOT exist\n";
    echo "  - Creating storage link...\n";
    system('php artisan storage:link');
}

echo "\n=== All checks passed! ===\n";
echo "You can now:\n";
echo "1. Visit: http://localhost:8000/products\n";
echo "2. Add your first product\n";
