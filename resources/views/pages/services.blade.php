@extends('layouts.app')
@section('title', 'Medical History')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Dublin, Nimbusyard runs Medical History as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Medical History</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Medical History</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusyard</h3><p>Reference, Approved, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Emergency contact, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Medical History</h3><p>Supplier SKU, Pack quantity, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusyard</h3><p>Location, Follow up, Severity, Witness</p></div></a></div>
</div></section>
@endsection
