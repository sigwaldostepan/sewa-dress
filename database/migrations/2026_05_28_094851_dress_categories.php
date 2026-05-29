<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dress_categories', function (Blueprint $table) {
            $table->foreignId('dress_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['dress_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dress_categories');
    }
};