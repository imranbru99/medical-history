@extends('layouts.app')
@section('title', 'Nimbusyard')
@section('meta_description', 'In Dublin, Nimbusyard runs Medical History as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Healthcare</p>
<h1>Medical History</h1>
<p>In Dublin, Nimbusyard runs Medical History as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusyard keeps</h2>
<p class="lede">These six books are the operating record for Medical History. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Medical History</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Medical History</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusyard</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Emergency contact, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Medical History</h3><p>Supplier SKU, Pack quantity, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusyard</h3><p>Location, Follow up, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@medical-history.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@medical-history.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
