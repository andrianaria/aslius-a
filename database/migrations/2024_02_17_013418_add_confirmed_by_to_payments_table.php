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
        Schema::table('payments', function (Blueprint $table) {
            // Add the confirmed_by column as an unsigned integer (assuming user id is an integer)
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('is_confirmed');

            // Set up the foreign key relation to the users table
            $table->foreign('confirmed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['confirmed_by']);

            // Remove the confirmed_by column
            $table->dropColumn('confirmed_by');
        });
    }
};
