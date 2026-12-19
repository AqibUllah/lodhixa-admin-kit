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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name')->nullable();
            $table->string('app_url')->nullable();
            $table->text('app_description')->nullable();
            $table->string('support_email')->nullable();
            $table->string('footer_text')->nullable();
            $table->string('footer_url')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('primary_color', 7)->nullable();
            $table->string('secondary_color', 7)->nullable();
            $table->string('default_theme', 20)->default('system');
            $table->boolean('sidebar_branding')->default(true);
            $table->string('locale', 20)->default('en');
            $table->string('timezone', 64)->default('UTC');
            $table->string('date_format', 50)->default('M j, Y');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
