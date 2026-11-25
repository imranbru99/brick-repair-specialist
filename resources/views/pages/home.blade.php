@extends('layouts.app')

@section('title', config('brand.name').' | Brick Repair & Tuckpointing Philadelphia')
@section('meta_description', 'Keycourse Brick Restoration specializes in historic tuckpointing, chimney rebuilds, and facade repairs across Philadelphia, PA.')

@section('content')
<section class="hero">
    <div class="hero-media" style="background-image:url('{{ config('brand.images.hero') }}')"></div>
    <div class="container hero-content fade-up">
        <div class="section-kicker" style="color:var(--accent)">Philadelphia masonry restoration</div>
        <h1>Keycourse Brick Restoration</h1>
        <p>{{ config('brand.tagline') }} Matched mortar, careful scaffolding, and repairs built for Mid-Atlantic freeze-thaw.</p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('contact') }}">Book an assessment</a>
            <a class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.45)" href="{{ route('services.index') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">What we restore</div>
        <h2>Brickwork that survives Philly winters.</h2>
        <p class="lead">From historic tuckpointing to chimney rebuilds and facade spalling repair, Keycourse matches craft to the original wall—not a one-mix patch.</p>
        <div class="grid-3">
            @foreach($services as $service)
                <article class="service-card">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->summary }}</p>
                    @if($service->starting_price)
                        <div class="price">From ${{ number_format($service->starting_price, 0) }}</div>
                    @endif
                    <a href="{{ route('services.show', $service) }}">View details →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container grid-2">
        <div>
            <div class="section-kicker">About Keycourse</div>
            <h2>A masonry crew obsessed with lasting joints.</h2>
            <p class="lead">We started Keycourse after too many soft-brick facades were ruined by hard Portland-only patches. Our masons sample mortar hardness and color on-site, plan access for tight streets, and leave elevations ready for the next freeze-thaw season.</p>
            <a class="btn btn-primary" href="{{ route('about') }}">Our story</a>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="Keycourse mason restoring brick facade" style="border-radius:1rem; box-shadow:0 20px 50px rgba(18,24,28,.15)">
        </div>
    </div>
</section>

<section class="section" style="background:var(--mist)">
    <div class="container">
        <div class="panel fade-up">
            <div class="section-kicker" style="color:var(--accent)">Ops preview</div>
            <h2 style="color:#fff;margin:0">ERP dashboard for masonry crews</h2>
            <p style="max-width:50ch;opacity:.9">Jobs, mortar inventory, invoices, and AI assistants live in one admin—so assessments become scaffolded installs without spreadsheet chaos.</p>
            <div class="stats">
                <div class="stat"><strong>3-yr</strong><span>workmanship warranty</span></div>
                <div class="stat"><strong>PHL</strong><span>Philadelphia metro focus</span></div>
                <div class="stat"><strong>2–5</strong><span>typical chimney days</span></div>
            </div>
            <img src="{{ config('brand.images.dashboard') }}" alt="Keycourse operations dashboard visual">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">From the journal</div>
        <h2>Masonry tips & restoration notes</h2>
        <div class="grid-3" style="margin-top:1.5rem">
            @foreach($posts as $post)
                <article>
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="height:180px;width:100%;object-fit:cover;border-radius:.75rem">
                    <h3 style="font-family:var(--font-display);font-size:1.45rem;margin:1rem 0 .4rem">{{ $post->title }}</h3>
                    <p style="color:rgba(18,24,28,.7)">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post) }}">Read →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container" style="text-align:center">
        <h2>Ready to restore your brick?</h2>
        <p class="lead" style="margin-inline:auto">Send photos of washout, spalling, or chimney damage—we’ll map a repair plan and timeline.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Request free assessment</a>
    </div>
</section>
@endsection
