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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_content_id')->constrained('training_contents')->onDelete('cascade');
            $table->string('question');
            $table->json('options'); // Array of options
            $table->string('correct_answer');
            $table->text('explanation')->nullable(); // Optional explanation for the answer
            $table->integer('points')->default(10); // Points for correct answer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
