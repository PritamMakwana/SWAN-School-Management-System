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
        Schema::table('tutor_subjects', function (Blueprint $table) {
            $table->enum('expertise', ['YES', 'NO'])->default('NO')->after('subject_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tutor_subjects', function (Blueprint $table) {
            $table->dropColumn('expertise');
        });
    }
};
