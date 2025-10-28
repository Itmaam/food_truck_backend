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
        Schema::table('categories', function (Blueprint $table) {
            $table->integer('status')->default(0)->after('name');
            $table->string('ar_lang')->nullable()->after('status');
            $table->string('image')->nullable()->after('ar_lang');
            $table->boolean('is_featured')->default(false)->after('icon');
            $table->boolean('is_popular')->default(false)->after('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            //
        });
    }
};
