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
       Schema::create('training_contents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('training_id')->constrained()->onDelete('cascade');
        $table->enum('type', ['video', 'text', 'quiz']);
        $table->string('title');
        $table->text('content')->nullable(); // teks / pertanyaan quiz
        $table->string('video_url')->nullable(); // link youtube
        $table->json('quiz_options')->nullable(); // pilihan jawaban
        $table->string('quiz_answer')->nullable(); // jawaban benar
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_contents');
    }
};
