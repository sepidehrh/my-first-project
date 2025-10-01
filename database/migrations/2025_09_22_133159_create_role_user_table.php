<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('role_user', function (Blueprint $table) {
            
            // ایجاد کلید خارجی برای user_id که به جدول users اشاره می‌کند
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // ایجاد کلید خارجی برای role_id که به جدول roles اشاره می‌کند
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            
            // تعیین یک کلید اصلی مرکب (Primary Key)
            $table->primary(['user_id', 'role_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_user');
    }
};
