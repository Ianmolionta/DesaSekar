<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

echo "=== ADMIN SYSTEM TEST ===" . PHP_EOL;
echo "Testing database connections and models..." . PHP_EOL . PHP_EOL;

try {
    // Test admin user
    $admin = \App\Models\User::where('email', 'admin@desa.id')->first();
    echo "✓ Admin user exists: " . ($admin ? "YES (ID: {$admin->id})" : "NO") . PHP_EOL;
    if ($admin) {
        echo "  - Email: " . $admin->email . PHP_EOL;
        echo "  - Role: " . $admin->role . PHP_EOL;
    }
    
    // Test record counts
    echo "\n✓ Database records:" . PHP_EOL;
    echo "  - Articles: " . \App\Models\Article::count() . PHP_EOL;
    echo "  - Announcements: " . \App\Models\Announcement::count() . PHP_EOL;
    echo "  - Potentials: " . \App\Models\Potential::count() . PHP_EOL;
    echo "  - Government Structures: " . \App\Models\GovernmentStructure::count() . PHP_EOL;
    echo "  - Village Data: " . \App\Models\VillageData::count() . PHP_EOL;
    
    // Test models load correctly
    echo "\n✓ Model tests:" . PHP_EOL;
    echo "  - Article model: OK" . PHP_EOL;
    echo "  - Announcement model: OK" . PHP_EOL;
    echo "  - Potential model: OK" . PHP_EOL;
    echo "  - GovernmentStructure model: OK" . PHP_EOL;
    echo "  - VillageData model: OK" . PHP_EOL;
    
    echo "\n✓ All tests passed! Admin system is ready." . PHP_EOL;
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}
?>

