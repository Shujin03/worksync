<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('study_loads') && !Schema::hasColumn('study_loads', 'attachment_path')) {
            Schema::table('study_loads', function (Blueprint $table) {
                $table->string('attachment_path')->nullable()->after('end_time');
            });
        }

        if (Schema::hasTable('user_availabilities') && !Schema::hasColumn('user_availabilities', 'approval_status')) {
            Schema::table('user_availabilities', function (Blueprint $table) {
                $table->string('approval_status')->default('Approved')->after('end_time');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('study_loads') && Schema::hasColumn('study_loads', 'attachment_path')) {
            Schema::table('study_loads', function (Blueprint $table) {
                $table->dropColumn('attachment_path');
            });
        }
    }
};