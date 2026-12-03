<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20); // subscription | tier
            $table->string('plan_key', 20); // 3m, 6m, 12m, bronze, silver, gold
            $table->unsignedBigInteger('amount'); // Toman
            $table->string('authority', 100)->nullable()->index();
            $table->string('ref_id', 100)->nullable();
            $table->string('status', 20)->default('pending'); // pending | paid | failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
