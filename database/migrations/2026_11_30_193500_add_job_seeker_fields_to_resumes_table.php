<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            if (!Schema::hasColumn('resumes', 'photo')) {
                $table->string('photo', 255)->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('resumes', 'email')) {
                $table->string('email', 150)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('resumes', 'whatsapp')) {
                $table->string('whatsapp', 30)->nullable()->after('email');
            }
            if (!Schema::hasColumn('resumes', 'gender')) {
                $table->string('gender', 20)->nullable()->after('whatsapp');
            }
            if (!Schema::hasColumn('resumes', 'birth_year')) {
                $table->unsignedSmallInteger('birth_year')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('resumes', 'military_status')) {
                $table->string('military_status', 40)->nullable()->after('birth_year');
            }
            if (!Schema::hasColumn('resumes', 'education_level')) {
                $table->string('education_level', 60)->nullable()->after('military_status');
            }
            if (!Schema::hasColumn('resumes', 'field_of_study')) {
                $table->string('field_of_study', 150)->nullable()->after('education_level');
            }
            if (!Schema::hasColumn('resumes', 'attendance_type')) {
                $table->string('attendance_type', 40)->nullable()->after('work_type');
            }
            if (!Schema::hasColumn('resumes', 'address')) {
                $table->string('address', 255)->nullable()->after('city_id');
            }
            if (!Schema::hasColumn('resumes', 'no_job_record')) {
                $table->boolean('no_job_record')->default(false)->after('experience_years');
            }
            if (!Schema::hasColumn('resumes', 'career_history')) {
                $table->json('career_history')->nullable()->after('no_job_record');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $cols = [
                'photo', 'email', 'whatsapp', 'gender', 'birth_year',
                'military_status', 'education_level', 'field_of_study',
                'attendance_type', 'address', 'no_job_record', 'career_history',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('resumes', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
