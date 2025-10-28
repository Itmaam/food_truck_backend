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
        Schema::create('food_trucks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->text('description');
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->decimal('latitude', 10, 8)->nullable(); // More precise naming and precision
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();

        });

        Schema::create('food_truck_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_truck_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('food_truck_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_truck_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('image')->nullable();
            $table->decimal('price', 8, 2)->nullable(); // Added price field
            $table->text('description')->nullable(); // Added description field
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('food_truck_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_truck_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('food_truck_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_truck_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sub_category_id')->constrained()->cascadeOnDelete(); // Fixed column name
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_truck_sub_categories');
        Schema::dropIfExists('food_truck_categories');
        Schema::dropIfExists('food_truck_menus');
        Schema::dropIfExists('food_truck_images');
        Schema::dropIfExists('food_trucks');
    }
};
