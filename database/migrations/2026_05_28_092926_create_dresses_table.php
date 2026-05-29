<?php

use App\Enums\DressSize;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dresses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->text('description');
            $table->decimal('price', 16, 2); // daily rent price
            $table->string('code', 9);
            $table->string('image');
            $table->integer('stock');
            $table->enum('size', array_column(DressSize::cases(), 'name'));
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dresses');
    }
};