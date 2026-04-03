<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$table = 'invoice_items';
echo "Columns for $table:\n";
$columns = Illuminate\Support\Facades\Schema::getColumnListing($table);
print_r($columns);
