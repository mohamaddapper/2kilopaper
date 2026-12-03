<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title', 150)->nullable();
            $table->text('message');
            $table->string('type', 20)->default('info'); // info | success | warning | danger
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_messages');
    }
};
