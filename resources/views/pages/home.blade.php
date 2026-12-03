@extends('layouts.app')
@section('title', 'Fieldhall')
@section('meta_description', 'In Nairobi, Fieldhall runs Video Production Manager as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Local business</p>
<h1>Video Production Manager</h1>
<p>In Nairobi, Fieldhall runs Video Production Manager as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldhall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldhall keeps</h2>
<p class="lede">These six books are the operating record for Video Production Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Video Production Manager</h3><p>Job title, Booked for, Charge, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Video Production Manager</h3><p>Account, Contact, Handler, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldhall</h3><p>Currency, Late fee, Approved, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Badge, Crew note, Language, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Video Production Manager</h3><p>Supplier contact, Contract until, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldhall</h3><p>Location, Follow up, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldhall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@video-production-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@video-production-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
