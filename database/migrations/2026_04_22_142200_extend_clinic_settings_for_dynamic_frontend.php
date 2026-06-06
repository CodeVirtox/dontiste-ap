<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clinic_settings', function (Blueprint $table): void {
            $table->string('site_name')->nullable()->after('clinic_name');
            $table->string('site_logo')->nullable()->after('logo');

            $table->string('hero_badge')->nullable()->after('short_address');
            $table->string('hero_title')->nullable()->after('hero_badge');
            $table->text('hero_description')->nullable()->after('hero_title');
            $table->string('hero_background_image')->nullable()->after('hero_description');

            $table->boolean('show_google_reviews')->default(true)->after('hero_background_image');
            $table->boolean('show_review_form')->default(true)->after('show_google_reviews');
            $table->boolean('show_quick_contact')->default(true)->after('show_review_form');
            $table->boolean('show_before_after')->default(true)->after('show_quick_contact');

            $table->boolean('google_reviews_enabled')->default(false)->after('show_before_after');
            $table->string('google_reviews_url')->nullable()->after('google_reviews_enabled');

            $table->boolean('enable_review_submission')->default(true)->after('google_reviews_url');
            $table->boolean('enable_quick_contact')->default(true)->after('enable_review_submission');
        });
    }

    public function down(): void
    {
        Schema::table('clinic_settings', function (Blueprint $table): void {
            $table->dropColumn([
                'site_name',
                'site_logo',
                'hero_badge',
                'hero_title',
                'hero_description',
                'hero_background_image',
                'show_google_reviews',
                'show_review_form',
                'show_quick_contact',
                'show_before_after',
                'google_reviews_enabled',
                'google_reviews_url',
                'enable_review_submission',
                'enable_quick_contact',
            ]);
        });
    }
};
