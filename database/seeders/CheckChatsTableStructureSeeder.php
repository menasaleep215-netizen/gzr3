<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CheckChatsTableStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "=== فحص هيكل جدول chats ===\n";
        
        // فحص الأعمدة الموجودة
        $columns = Schema::getColumnListing('chats');
        echo "الأعمدة الموجودة:\n";
        foreach ($columns as $column) {
            echo "- $column\n";
        }
        
        // فحص تفاصيل الأعمدة
        echo "\n=== تفاصيل الأعمدة ===\n";
        $tableInfo = DB::select("DESCRIBE chats");
        foreach ($tableInfo as $column) {
            echo "العمود: {$column->Field} | النوع: {$column->Type} | NULL: {$column->Null} | افتراضي: {$column->Default}\n";
        }
        
        // فحص البيانات الموجودة
        echo "\n=== عدد الرسائل الموجودة ===\n";
        $count = DB::table('chats')->count();
        echo "عدد الرسائل: $count\n";
        
        if ($count > 0) {
            echo "\n=== عينة من البيانات ===\n";
            $sample = DB::table('chats')->limit(3)->get();
            foreach ($sample as $chat) {
                echo "ID: {$chat->id} | ";
                if (isset($chat->user_id)) {
                    echo "user_id: {$chat->user_id} | ";
                }
                if (isset($chat->chatter_type)) {
                    echo "chatter_type: {$chat->chatter_type} | ";
                }
                if (isset($chat->chatter_id)) {
                    echo "chatter_id: {$chat->chatter_id} | ";
                }
                echo "message: " . substr($chat->message, 0, 30) . "...\n";
            }
        }
    }
}