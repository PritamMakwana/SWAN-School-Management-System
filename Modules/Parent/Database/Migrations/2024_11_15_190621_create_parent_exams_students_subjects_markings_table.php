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
        Schema::create('parent_exams_students_subjects_markings', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('parent_exam_id');
            $table->foreign('parent_exam_id')->references('id')->on('parent_exams')->onDelete('cascade');

            $table->unsignedBigInteger('parent_kids_id');
            $table->foreign('parent_kids_id')->references('id')->on('parent_kids')->onDelete('cascade');
            
            $table->string('subject_name')->nullable();
            $table->decimal('number', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_exams_students_subjects_markings');
    }
};
