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
        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->boolean('is_received')->default(false); // Change 'some_existing_column' to the actual column after which you want to place 'is_received'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_label_items', function (Blueprint $table) {
            $table->dropColumn('is_received');
        });
    }
};
