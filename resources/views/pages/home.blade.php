@extends('layouts.app')

@section('title', 'Catequiz')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Catequiz</h1>
        <p>Catequiz writes one question, the verse that answers it, and the age group that should hear it in class this month.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Quiz</a></div>
        <ul><li><strong>Question</strong> — recorded on each quiz row.</li><li><strong>Answer verse</strong> — recorded on each quiz row.</li><li><strong>Age</strong> — recorded on each quiz row.</li><li><strong>Points</strong> — recorded on each quiz row.</li><li><strong>Teacher reviewed</strong> — recorded on each quiz row.</li><li><strong>Book</strong> — recorded on each quiz row.</li><li><strong>Explanation</strong> — recorded on each quiz row.</li></ul>
    </div>
</section>
@endsection
