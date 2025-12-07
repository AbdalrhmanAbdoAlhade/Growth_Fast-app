<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name');
            $table->text('app_description')->nullable();
            $table->string('app_logo')->nullable(); // لوجو
            $table->string('platform_name'); // اسم المنصة
            $table->string('platform_link'); // لينك المنصة
            $table->string('contact_phone'); // رقم الهاتف
            $table->string('contact_email'); // البريد الالكتروني
            $table->string('contact_address'); // العنوان
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
