<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_cards', function (Blueprint $table) {
            $table->id();
            $table->string('question_text');
            $table->string('answer_verse');
            $table->string('age_band');
            $table->unsignedInteger('points')->default(0);
            $table->boolean('reviewed')->default(false);
            $table->string('book_name');
            $table->text('explanation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_cards');
    }
};
