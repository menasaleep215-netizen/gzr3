<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            // إضافة الحقول الجديدة للـ polymorphic relationship
            $table->string('chatter_type')->nullable()->after('user_id'); // نوع المستخدم (User أو Student)
            $table->unsignedBigInteger('chatter_id')->nullable()->after('chatter_type'); // معرف المستخدم
            
            // إضافة فهرس للـ polymorphic relationship
            $table->index(['chatter_type', 'chatter_id']);
        });
        
        // نقل البيانات الموجودة من user_id إلى النظام الجديد
        DB::statement("UPDATE chats SET chatter_type = 'App\\\\Models\\\\User', chatter_id = user_id WHERE user_id IS NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            // إزالة الحقول الجديدة
            $table->dropIndex(['chatter_type', 'chatter_id']);
            $table->dropColumn(['chatter_type', 'chatter_id']);
        });
    }
};
