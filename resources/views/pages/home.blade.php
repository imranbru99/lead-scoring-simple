@extends('layouts.app')

@section('title', 'Scorelead')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Scorelead</h1>
        <p>Scorelead gives a lead a score, a reason, and a yes or no on calling this week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Scores</a>
        </div>
        <ul><li><strong>Lead</strong> — stored on each Lead Scoring Simple record.</li><li><strong>Score</strong> — stored on each Lead Scoring Simple record.</li><li><strong>Reason</strong> — stored on each Lead Scoring Simple record.</li><li><strong>Call this week</strong> — stored on each Lead Scoring Simple record.</li></ul>
    </div>
</section>
@endsection
