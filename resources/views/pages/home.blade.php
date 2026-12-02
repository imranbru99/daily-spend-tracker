@extends('layouts.app')

@section('title', 'Dayspend')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Dayspend</h1>
        <p>Dayspend records only what left your pocket on one date, with a need-or-want mark.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Today spend</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Daily Spend Tracker record.</li><li><strong>Item</strong> — stored on each Daily Spend Tracker record.</li><li><strong>Amount</strong> — stored on each Daily Spend Tracker record.</li><li><strong>Need</strong> — stored on each Daily Spend Tracker record.</li><li><strong>Note</strong> — stored on each Daily Spend Tracker record.</li></ul>
    </div>
</section>
@endsection
