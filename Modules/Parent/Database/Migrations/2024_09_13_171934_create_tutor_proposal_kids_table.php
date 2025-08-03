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
        Schema::create('tutor_proposal_kids', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tutor_proposal_id');
            $table->foreign('tutor_proposal_id')->references('id')->on('tutor_proposals')->onDelete('cascade');

            $table->biginteger('parent_kid_id')->unsigned();

            $table->enum('accepted', ['YES', 'NO'])->default('NO')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutor_proposal_kids');
    }
};
