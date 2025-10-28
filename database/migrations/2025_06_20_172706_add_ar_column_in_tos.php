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
        Schema::table('t_o_s', function (Blueprint $table) {
            $table->text('content_ar')->nullable()->after('content'); // Arabic content of the terms of service
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_o_s', function (Blueprint $table) {
            //
        });
    }
};
