@extends('layouts.app')
@section('title', 'Yarrowhall')
@section('meta_description', 'Hotel Chain Extra at Yarrowhall is how a Riyadh desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Local business</p>
<h1>Hotel Chain Extra</h1>
<p>Hotel Chain Extra at Yarrowhall is how a Riyadh desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowhall keeps</h2>
<p class="lede">These six books are the operating record for Hotel Chain Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Chain Extra</h3><p>Folio, Room, Rate, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Chain Extra</h3><p>Account, Phone, City, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowhall</h3><p>Reference, Receipt sent, Currency, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Badge, Crew note, Language, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Chain Extra</h3><p>Supplier contact, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowhall</h3><p>Witness, File reference, Cost impact, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-chain-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-chain-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
