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
        // Schema::table('parent_kids', function (Blueprint $table) {
        //     $table->dropForeign(['user_id']);
        //     $table->foreign('user_id')->references('user_id')->on('user_details')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('parent_kids', function (Blueprint $table) {
        //     $table->dropForeign(['user_id']);
        //     $table->foreign('user_id')->references('id')->on('user_details')->onDelete('cascade');
        // });
    }
};
