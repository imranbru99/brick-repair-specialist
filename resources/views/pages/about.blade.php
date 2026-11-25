@extends('layouts.app')

@section('title', 'About | '.config('brand.name'))

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker">About</div>
        <h2>Match the craft. Fix the moisture path.</h2>
        <p class="lead">Keycourse Brick Restoration is a Philadelphia masonry team that treats tuckpointing and chimney work like building science—because soft brick fails when repairs ignore water.</p>
    </div>
</section>
<section class="section" style="padding-top:1rem">
    <div class="container grid-2">
        <div class="article-body">
            <p>We built Keycourse for homeowners and property managers who want facade repairs that survive Mid-Atlantic freeze-thaw—not cosmetic patches that wash out in two winters.</p>
            <p>Every project includes an on-site assessment, mortar and brick matching samples, access planning for dense streets, and a warranty walkthrough. The ERP behind the scenes tracks inventory, crew schedules, and invoices so your timeline stays honest.</p>
            <p><strong>Service area:</strong> Philadelphia, South Philly, Center City, Chestnut Hill, Main Line, Ardmore, and nearby suburbs.</p>
        </div>
        <img src="{{ config('brand.images.about') }}" alt="About Keycourse Brick Restoration" style="border-radius:1rem">
    </div>
</section>
@endsection
