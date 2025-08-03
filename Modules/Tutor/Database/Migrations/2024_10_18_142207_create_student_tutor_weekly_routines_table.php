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
        Schema::create('student_tutor_weekly_routines', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');
            $table->foreign('student_id')->references('id')->on('parent_kids')->onDelete('cascade');

            $table->string('week')->nullable();
            $table->string('subjects')->nullable();

            $table->unsignedBigInteger('tutor_id');
            $table->foreign('tutor_id')->references('user_id')->on('user_details')->onDelete('cascade');
         
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_tutor_weekly_routines');
    }
};
