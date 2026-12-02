@extends('layouts.app')

@section('title', 'Sentledger')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Christianity</p>
        <h1>Sentledger</h1>
        <p>Sentledger names a sent worker, the field they serve, the monthly gift, and the date of the last letter the church received.</p>
        <p>Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Sent</a></div>
        <ul><li><strong>Worker</strong> — recorded on each sent row.</li><li><strong>Field</strong> — recorded on each sent row.</li><li><strong>Monthly gift</strong> — recorded on each sent row.</li><li><strong>Last letter</strong> — recorded on each sent row.</li><li><strong>Newsletter this month</strong> — recorded on each sent row.</li><li><strong>Sending church</strong> — recorded on each sent row.</li><li><strong>Prayer need</strong> — recorded on each sent row.</li></ul>
    </div>
</section>
@endsection
