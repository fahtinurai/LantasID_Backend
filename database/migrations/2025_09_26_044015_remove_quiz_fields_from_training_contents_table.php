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
        Schema::table('training_contents', function (Blueprint $table) {
            $table->dropColumn(['quiz_options', 'quiz_answer']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_contents', function (Blueprint $table) {
            $table->json('quiz_options')->nullable();
            $table->string('quiz_answer')->nullable();
        });
    }
};
