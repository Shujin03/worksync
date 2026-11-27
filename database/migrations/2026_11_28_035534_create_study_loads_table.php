<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('study_loads')) {
            Schema::create('study_loads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('subject_code')->nullable();
                $table->string('subject_title');
                $table->string('day_of_week');
                $table->time('start_time');
                $table->time('end_time');
                $table->string('attachment_path')->nullable();
                $table->string('approval_status')->default('Approved');
                $table->timestamps();
            });
        } elseif (!Schema::hasColumn('study_loads', 'attachment_path')) {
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
        Schema::dropIfExists('study_loads');

        if (Schema::hasTable('user_availabilities') && Schema::hasColumn('user_availabilities', 'approval_status')) {
            Schema::table('user_availabilities', function (Blueprint $table) {
                $table->dropColumn('approval_status');
            });
        }
    }
};