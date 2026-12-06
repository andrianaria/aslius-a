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
        Schema::table('pulling_stocks', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign(['packing_label_id']);
            // Drop the column
            $table->dropColumn('packing_label_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pulling_stocks', function (Blueprint $table) {
            $table->unsignedBigInteger('packing_label_id');
            // Add the foreign key constraint
            $table->foreign('packing_label_id')->references('id')->on('packing_labels');
        });
    }
};
