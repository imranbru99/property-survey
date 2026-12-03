@extends('layouts.app')
@section('title', 'Hearthtable')
@section('meta_description', 'In Amsterdam, Hearthtable runs Property Survey as the daily book of the portfolio, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Real estate</p>
<h1>Property Survey</h1>
<p>In Amsterdam, Hearthtable runs Property Survey as the daily book of the portfolio, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthtable keeps</h2>
<p class="lede">These six books are the operating record for Property Survey. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Survey</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Survey</h3><p>Account, Contact, Customer since, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthtable</h3><p>Currency, Money note, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Station, Skill, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Survey</h3><p>Supplier contact, Minimum order, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthtable</h3><p>Entry, Happened, Time, Owner</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-survey.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-survey.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
