<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "Columns in subjects table:\n";
$columns = Schema::getColumnListing('subjects');
foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\nTable structure:\n";
$structure = DB::select('DESCRIBE subjects');
foreach ($structure as $column) {
    echo "- {$column->Field}: {$column->Type} (Null: {$column->Null}, Default: {$column->Default})\n";
}