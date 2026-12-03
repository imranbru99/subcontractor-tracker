@extends('layouts.app')
@section('title', 'Swiftforge')
@section('meta_description', 'Subcontractor Tracker is the operating desk Swiftforge uses in Jakarta for construction work: customers, stock, money, and the people on the site.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Construction</p>
<h1>Subcontractor Tracker</h1>
<p>Subcontractor Tracker is the operating desk Swiftforge uses in Jakarta for construction work: customers, stock, money, and the people on the site.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftforge keeps</h2>
<p class="lede">These six books are the operating record for Subcontractor Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Subcontractor Tracker</h3><p>Job code, Site, Percent done, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Subcontractor Tracker</h3><p>Account, Contact, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftforge</h3><p>Payer, Due, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Role title, Hourly rate, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Subcontractor Tracker</h3><p>Item, Last cost, Lead days, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftforge</h3><p>Location, What happened, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@subcontractor-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@subcontractor-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
