<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shifts') && !Schema::hasColumn('shifts', 'allow_early_clock_in')) {
            Schema::table('shifts', function (Blueprint $table) {
                $table->boolean('allow_early_clock_in')->default(false)->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shifts') && Schema::hasColumn('shifts', 'allow_early_clock_in')) {
            Schema::table('shifts', function (Blueprint $table) {
                $table->dropColumn('allow_early_clock_in');
            });
        }
    }
};