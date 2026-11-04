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
        Schema::table('user_availabilities', function (Blueprint $table) {
            if (!Schema::hasColumn('user_availabilities', 'day_of_week')) {
                $table->string('day_of_week')->after('user_id');
            }
            if (!Schema::hasColumn('user_availabilities', 'is_available')) {
                $table->boolean('is_available')->default(true)->after('day_of_week');
            }
            if (!Schema::hasColumn('user_availabilities', 'start_time')) {
                $table->time('start_time')->nullable()->after('is_available');
            }
            if (!Schema::hasColumn('user_availabilities', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_availabilities', function (Blueprint $table) {
            //
        });
    }
};
