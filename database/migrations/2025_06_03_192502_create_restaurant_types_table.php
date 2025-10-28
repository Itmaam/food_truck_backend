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
        Schema::create('restaurant_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Name of the restaurant type
            $table->string('ar_lang'); // Arabic name of the restaurant type
            $table->string('slug')->nullable()->unique(); // Unique slug for the restaurant type
            $table->text('description')->nullable(); // Description of the restaurant type
            $table->string('image')->nullable(); // Image URL for the restaurant type
            $table->boolean('is_active')->default(true); // Status of the restaurant type, active or not
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_types');
    }
};
