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
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('inter_id')->nullable()->after('quote_request_id');
            $table->foreign('inter_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_request_details', function (Blueprint $table) {
            $table->dropForeign(['inter_id']);
            $table->dropColumn('inter_id');
        });
    }
};