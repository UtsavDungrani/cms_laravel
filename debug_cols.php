<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tableName = 'users';
$details = Illuminate\Support\Facades\DB::select("DESCRIBE $tableName");

echo "Column Details for $tableName:\n";
echo str_pad("Field", 20) . str_pad("Null", 10) . str_pad("Default", 20) . "\n";
echo str_repeat("-", 50) . "\n";

foreach ($details as $d) {
    if (in_array($d->Field, ['aadhar_card', 'address', 'State', 'country', 'pincode', 'userImage'])) {
        echo str_pad($d->Field, 20) . str_pad($d->Null, 10) . str_pad($d->Default ?? 'NULL', 20) . "\n";
    }
}
