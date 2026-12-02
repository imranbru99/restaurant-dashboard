@extends('layouts.app')
@section('title', 'Mapledesk')
@section('meta_description', 'Open Mapledesk when the kitchen in Madrid needs Restaurant Dashboard handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Restaurant</p>
<h1>Restaurant Dashboard</h1>
<p>Open Mapledesk when the kitchen in Madrid needs Restaurant Dashboard handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Mapledesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Mapledesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Dashboard</h3><p>Ticket, Table, Covers, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Dashboard</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Mapledesk</h3><p>Money record, Due, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Person, Phone, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Dashboard</h3><p>Supplier, Last cost, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Mapledesk</h3><p>Entry, Location, Severity, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Mapledesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
