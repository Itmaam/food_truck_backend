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
        Schema::create('t_o_s', function (Blueprint $table) {
            $table->id();
            $table->text('content'); // Content of the terms of service
            $table->boolean('is_active')->default(true); // Indicates if the terms are currently active
            $table->string('version')->nullable(); // Version of the terms of service
            $table->date('effective_date')->nullable(); // Date when the terms become effective
            $table->string('last_updated_by')->nullable(); // User who last updated the terms
            $table->date('last_updated_at')->nullable(); // Date when the terms were last updated
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_o_s');
    }
};
