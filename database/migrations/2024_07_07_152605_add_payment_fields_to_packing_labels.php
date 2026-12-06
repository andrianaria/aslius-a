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
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->decimal('conversion_rate', 10, 4)->default(16000);
            $table->decimal('total_price_in_idr', 15, 4)->nullable();
            $table->unsignedBigInteger('paid_by')->nullable();

            // Add a foreign key constraint if needed
            // Assuming there's a users table and paid_by refers to user id
            $table->foreign('paid_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packing_labels', function (Blueprint $table) {
            $table->dropColumn('is_paid');
            $table->dropColumn('paid_at');
            $table->dropColumn('conversion_rate');
            $table->dropColumn('total_price_in_idr');
            $table->dropColumn('paid_by');

            // Drop the foreign key constraint if it was added
            $table->dropForeign(['paid_by']);
        });
    }
};
