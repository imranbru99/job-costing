@extends('layouts.app')

@section('title', 'Jobcosting')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Jobcosting</h1>
        <p>Jobcosting adds labor and materials against a job and compares them to the quote.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Job cost</a>
        </div>
        <ul><li><strong>Job</strong> — stored on each Job Costing record.</li><li><strong>Labor</strong> — stored on each Job Costing record.</li><li><strong>Materials</strong> — stored on each Job Costing record.</li><li><strong>Quoted</strong> — stored on each Job Costing record.</li></ul>
    </div>
</section>
@endsection
