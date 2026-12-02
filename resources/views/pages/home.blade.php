@extends('layouts.app')

@section('title', 'Skillline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Skillline</h1>
        <p>Skillline names a skill, a level word, the last practice date, and the next drill.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Skills</a>
        </div>
        <ul><li><strong>Skill</strong> — stored on each Skill Tracker record.</li><li><strong>Level</strong> — stored on each Skill Tracker record.</li><li><strong>Last practice</strong> — stored on each Skill Tracker record.</li><li><strong>Next drill</strong> — stored on each Skill Tracker record.</li></ul>
    </div>
</section>
@endsection
