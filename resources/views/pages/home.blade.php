@extends('layouts.app')

@section('title', 'Sourcenote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Sourcenote</h1>
        <p>Sourcenote ties a claim to a source, a quote, and whether you have checked the page.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Research</a>
        </div>
        <ul><li><strong>Claim</strong> — stored on each Research Notes record.</li><li><strong>Source</strong> — stored on each Research Notes record.</li><li><strong>Quote</strong> — stored on each Research Notes record.</li><li><strong>Checked</strong> — stored on each Research Notes record.</li></ul>
    </div>
</section>
@endsection
