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
        Schema::create('privacy_policies', function (Blueprint $table) {
            $table->id();
            $table->text('content'); // Content of the privacy policy
            $table->boolean('is_active')->default(true); // Indicates if the policy is currently active
            $table->string('version')->nullable(); // Version of the privacy policy
            $table->date('effective_date')->nullable(); // Date when the policy becomes effective
            $table->string('last_updated_by')->nullable(); // User who last updated the policy
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privacy_policies');
    }
};
