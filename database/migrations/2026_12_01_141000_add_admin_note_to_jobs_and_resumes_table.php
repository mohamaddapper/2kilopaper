<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_postings') && !Schema::hasColumn('job_postings', 'admin_note')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->text('admin_note')->nullable()->after('status');
            });
        }
        if (Schema::hasTable('resumes') && !Schema::hasColumn('resumes', 'admin_note')) {
            Schema::table('resumes', function (Blueprint $table) {
                $table->text('admin_note')->nullable()->after('status');
            });
        }
        if (Schema::hasTable('companies') && !Schema::hasColumn('companies', 'admin_note')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->text('admin_note')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        foreach (['job_postings', 'resumes', 'companies'] as $tbl) {
            if (Schema::hasTable($tbl) && Schema::hasColumn($tbl, 'admin_note')) {
                Schema::table($tbl, fn (Blueprint $table) => $table->dropColumn('admin_note'));
            }
        }
    }
};
