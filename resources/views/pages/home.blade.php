@extends('layouts.app')
@section('title', 'Atlaspoint')
@section('meta_description', 'Farm Extra is the operating desk Atlaspoint uses in Lagos for local business work: customers, stock, money, and the people on the desk.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Local business</p>
<h1>Farm Extra</h1>
<p>Farm Extra is the operating desk Atlaspoint uses in Lagos for local business work: customers, stock, money, and the people on the desk.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlaspoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlaspoint keeps</h2>
<p class="lede">These six books are the operating record for Farm Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Extra</h3><p>Job title, Booked for, Charge, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Extra</h3><p>Account, Phone, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlaspoint</h3><p>Currency, Approved, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Station, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Extra</h3><p>Supplier contact, Minimum order, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlaspoint</h3><p>Entry, Happened, Time, Owner</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlaspoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
