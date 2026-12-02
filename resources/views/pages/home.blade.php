@extends('layouts.app')
@section('title', 'Juniperworks')
@section('meta_description', 'Penang is where Juniperworks put Recipe Cost Calculator. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Restaurant</p>
<h1>Recipe Cost Calculator</h1>
<p>Penang is where Juniperworks put Recipe Cost Calculator. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperworks keeps</h2>
<p class="lede">These six books are the operating record for Recipe Cost Calculator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Recipe Cost Calculator</h3><p>Recipe, Portions, Food cost, Tested on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Recipe Cost Calculator</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperworks</h3><p>Money record, Issued, Chase on, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Person, Hourly rate, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Recipe Cost Calculator</h3><p>Supplier, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperworks</h3><p>Entry, Owner, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@recipe-cost-calculator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@recipe-cost-calculator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
