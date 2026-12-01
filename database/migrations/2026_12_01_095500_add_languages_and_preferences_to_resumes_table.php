<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            if (!Schema::hasColumn('resumes', 'languages')) {
                $table->json('languages')->nullable()->after('career_history');
            }
            if (!Schema::hasColumn('resumes', 'preferences')) {
                $table->json('preferences')->nullable()->after('languages');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            if (Schema::hasColumn('resumes', 'languages')) {
                $table->dropColumn('languages');
            }
            if (Schema::hasColumn('resumes', 'preferences')) {
                $table->dropColumn('preferences');
            }
        });
    }
};
