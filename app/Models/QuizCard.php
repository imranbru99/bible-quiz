<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizCard extends Model
{
    protected $table = 'quiz_cards';

    protected $fillable = ['question_text', 'answer_verse', 'age_band', 'points', 'reviewed', 'book_name', 'explanation'];

    protected $casts = ['reviewed' => 'boolean'];
}
