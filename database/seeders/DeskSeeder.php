<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\QuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 1'],
            [
                'question_text' => 'Question 1',
                'answer_verse' => 'Answer verse 1',
                'age_band' => 'children',
                'points' => 3,
                'reviewed' => true,
                'book_name' => 'Book 1',
                'explanation' => 'Notes for explanation on record 1.'
            ]
        );
        \App\Models\QuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 2'],
            [
                'question_text' => 'Question 2',
                'answer_verse' => 'Answer verse 2',
                'age_band' => 'youth',
                'points' => 7,
                'reviewed' => false,
                'book_name' => 'Book 2',
                'explanation' => 'Notes for explanation on record 2.'
            ]
        );
        \App\Models\QuizCard::query()->updateOrCreate(
            ['question_text' => 'Question 3'],
            [
                'question_text' => 'Question 3',
                'answer_verse' => 'Answer verse 3',
                'age_band' => 'adults',
                'points' => 11,
                'reviewed' => true,
                'book_name' => 'Book 3',
                'explanation' => 'Notes for explanation on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Catequiz Ministry',
                'reach' => 'desk1@bible-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Catequiz Ministry',
                'reach' => 'desk2@bible-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Catequiz Ministry',
                'reach' => 'desk3@bible-quiz.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
