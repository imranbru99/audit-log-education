@extends('layouts.app')
@section('title', 'Juniperroom')
@section('meta_description', 'In Lisbon, Juniperroom runs Audit Log Education as the daily book of the campus, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Education</p>
<h1>Audit Log Education</h1>
<p>In Lisbon, Juniperroom runs Audit Log Education as the daily book of the campus, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperroom keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Education</h3><p>Learner code, Course, Session date, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Education</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperroom</h3><p>Reference, Receipt sent, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Skill, Overtime ok, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Education</h3><p>Ships from, Supply note, Tax number, Pack quantity</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperroom</h3><p>Location, Follow up, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
