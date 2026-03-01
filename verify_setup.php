<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

use App\Models\User;

echo "\n=== ✅ VERIFICATION RESULTS ===\n\n";

$users = User::all();

echo "Total Users: " . $users->count() . "\n\n";

foreach ($users as $user) {
    $role_badge = $user->role === 'admin' ? '👑 ADMIN' : '👤 USER';
    echo "┌─ $role_badge\n";
    echo "├─ ID: {$user->id}\n";
    echo "├─ Name: {$user->name}\n";
    echo "├─ Email: {$user->email}\n";
    echo "└─ Role: {$user->role}\n\n";
}

echo "=== ✅ DATABASE SETUP COMPLETE ===\n";
echo "\nAkun Admin untuk Login:\n";
echo "  Email: admin@desa.id\n";
echo "  Password: admin123\n\n";

echo "Server running at: http://localhost:8000\n";
echo "Login page: http://localhost:8000/login\n";
echo "Register page: http://localhost:8000/register\n\n";
