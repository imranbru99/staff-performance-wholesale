@extends('layouts.app')
@section('title', 'Northdock')
@section('meta_description', 'Staff Performance Wholesale is the operating desk Northdock uses in Rome for wholesale work: customers, stock, money, and the people on the warehouse.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Rome · Wholesale</p>
<h1>Staff Performance Wholesale</h1>
<p>Staff Performance Wholesale is the operating desk Northdock uses in Rome for wholesale work: customers, stock, money, and the people on the warehouse.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Northdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Northdock keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Wholesale</h3><p>Order number, Account, Channel, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Wholesale</h3><p>Account, Contact, Channel, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northdock</h3><p>Currency, Money note, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Rome</h3><p>Station, Review, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Wholesale</h3><p>Supplier SKU, Next delivery, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northdock</h3><p>Witness, Minutes, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Northdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
