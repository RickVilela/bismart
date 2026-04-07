<?php
// database/migrations/2024_01_01_000001_create_bi_models_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bi_models', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 60);
            $table->text('description')->nullable();
            $table->string('embed_url', 1000);
            $table->string('icon', 10)->default('📊');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bi_models');
    }
};
