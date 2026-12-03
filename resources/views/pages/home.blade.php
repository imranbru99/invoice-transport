@extends('layouts.app')
@section('title', 'Riverline')
@section('meta_description', 'Open Riverline when the fleet in Dhaka needs Invoice Transport handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Transport</p>
<h1>Invoice Transport</h1>
<p>Open Riverline when the fleet in Dhaka needs Invoice Transport handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverline keeps</h2>
<p class="lede">These six books are the operating record for Invoice Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Transport</h3><p>Invoice number, Bill to, Due, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Transport</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverline</h3><p>Money record, Payer, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Person, Role title, Shift, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Transport</h3><p>Supplier, Item, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverline</h3><p>Entry, Happened, Owner, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
