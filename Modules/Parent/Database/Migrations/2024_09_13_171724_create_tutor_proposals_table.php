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
        Schema::create('tutor_proposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id');

            $table->unsignedBigInteger('tutor_id');

            $table->foreign('parent_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');

            $table->enum('status',['request_to_hire','accepted_by_tutor','rejected_by_tutor','approve_by_parent'])->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_proposals');
    }
};
