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
        Schema::create('tutor_parent_kid_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_kid_id');
            $table->foreign('parent_kid_id')->references('id')->on('parent_kids')->onDelete('cascade');
            $table->unsignedBigInteger('tutor_id');
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');
            $table->decimal('monthly_fee', 8, 2)->nullable();
            $table->string('coaching_timing')->nullable();
            $table->string('monthly_payout_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_parent_kid_sessions');
    }
};
