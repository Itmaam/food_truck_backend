<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('food_truck_working_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_truck_id')->constrained()->onDelete('cascade');
            $table->string('day'); // e.g., 'Monday', 'Tuesday', etc.
            $table->time('opening_time')->nullable();
            $table->time('closing_time')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->timestamps();

            $table->index(['food_truck_id', 'day']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_truck_working_hours');
    }
};
