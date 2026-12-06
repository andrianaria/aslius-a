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
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('sales_type_id');
            $table->string('status');
            $table->string('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->boolean('is_shipped')->default(false);
            $table->timestamp('shipped_at')->nullable();
            $table->decimal('shipping_price', 20, 2)->default(0);
            $table->decimal('total_amount', 20, 2)->default(0);
            $table->string('logistics')->nullable();
            $table->string('delivery_status')->nullable();
            $table->string('tracking_id')->nullable();
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->boolean('is_canceled')->default(false);
            $table->timestamp('canceled_at')->nullable();
            $table->string('canceled_reason')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('event_id')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('sales_type_id')->references('id')->on('sales_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
