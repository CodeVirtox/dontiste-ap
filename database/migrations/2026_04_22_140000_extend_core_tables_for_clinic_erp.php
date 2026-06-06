<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('duration_minutes')->nullable()->after('description');
            $table->decimal('price', 10, 2)->nullable()->after('duration_minutes');
        });

        DB::table('services')
            ->whereNull('duration_minutes')
            ->update(['duration_minutes' => DB::raw('default_duration_minutes')]);

        DB::table('services')
            ->whereNull('price')
            ->update(['price' => DB::raw('base_price')]);

        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('is_urgent')->default(false)->index()->after('status');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('duration_minutes');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->text('doctor_notes')->nullable()->after('medical_notes');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('doctor_notes');
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['is_urgent', 'paid_amount']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['duration_minutes', 'price']);
        });
    }
};
