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
        Schema::create('parent_tutor_payment_details', function (Blueprint $table) {
            $table->id();
            $table->decimal('teaching_amount', 10, 2)->nullable();
            $table->enum('send_via', ['online', 'cash'])->default('cash');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('tutor_id')->nullable();
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('teaching_amount_status', ['pending', 'paid', 'rejected'])->default('pending');
            $table->decimal('commission_amount', 10, 2)->nullable();
            $table->enum('commission_amount_status', ['success', 'failure', 'pending'])->default('pending');
            $table->integer('transaction_id')->nullable();
            $table->json('api_response')->nullable();
            $table->string('month')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_tutor_payment_details');
    }
};
