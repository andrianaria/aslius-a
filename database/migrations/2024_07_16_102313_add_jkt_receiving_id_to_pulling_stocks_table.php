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
            $table->unsignedBigInteger('jkt_receiving_id')->nullable()->after('id');

            $table->foreign('jkt_receiving_id')->references('id')->on('jkt_receiving')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pulling_stocks', function (Blueprint $table) {
            $table->dropForeign(['jkt_receiving_id']);
            $table->dropColumn('jkt_receiving_id');
        });
    }
};
