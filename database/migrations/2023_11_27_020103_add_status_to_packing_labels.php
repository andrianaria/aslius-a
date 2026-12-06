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
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->string('status')->default('pending'); // Add 'status' field with a default value
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->dropColumn('status'); // Remove the 'status' field
        });
    }
};
