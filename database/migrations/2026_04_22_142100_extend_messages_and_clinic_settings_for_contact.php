<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table): void {
            $table->string('subject', 120)->nullable()->after('email');
        });

        Schema::table('clinic_settings', function (Blueprint $table): void {
            $table->string('facebook_url')->nullable()->after('address');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('whatsapp_number')->nullable()->after('instagram_url');
            $table->string('short_address')->nullable()->after('whatsapp_number');
        });
    }

    public function down(): void
    {
        Schema::table('clinic_settings', function (Blueprint $table): void {
            $table->dropColumn(['facebook_url', 'instagram_url', 'whatsapp_number', 'short_address']);
        });

        Schema::table('messages', function (Blueprint $table): void {
            $table->dropColumn('subject');
        });
    }
};
