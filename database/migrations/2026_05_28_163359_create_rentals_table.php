<?php

use App\Enums\RentalStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->date('rental_date')->default(now());
            $table->date('return_date')->default(now())->nullable(true);
            $table->decimal('total_price', 16, 2);
            $table->string('notes')->nullable(true);
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->enum('status', array_column(RentalStatus::cases(), 'value'))->default(RentalStatus::OnGoing);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};