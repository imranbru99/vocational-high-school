@extends('layouts.app')

@section('title', 'Tradehaven Vocational High')
@section('meta_description', 'Pittsburgh vocational high with welding, culinary, and healthcare shop blocks, OSHA logs, apprenticeship matching, and employer showcases on one ERP — so tool checkouts, certification fees, and placement notes stop living in clipboards.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tradehaven<br>Vocational High</h1>
        <p>Pittsburgh vocational high with welding, culinary, and healthcare shop blocks, OSHA logs, apprenticeship matching, and employer showcases on one ERP — so tool checkouts, certification fees, and placement notes stop living in clipboards.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a shop tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore trade pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tradehaven offers shop tours, trade pathway planning, shop safety certifications, apprenticeship intake, job placement coaching, and industry showcase events across the Steel Valley.</p>
        <div class="grid-3">
            @foreach([
                ['shop-tour','Shop Tour','Lab walk-through with safety overview.','https://images.unsplash.com/photo-1504914039237-892dcc534a7d?auto=format&fit=crop&w=1600&q=80'],
                ['trade-pathways','Trade Pathways','Welding, culinary, auto, health.','https://images.unsplash.com/photo-1581092162383-8987c1d20f2c?auto=format&fit=crop&w=1600&q=80'],
                ['apprenticeship-intake','Apprenticeship Intake','Employer matching and starters.','https://images.unsplash.com/photo-1504306190776-6a8b3a94e222?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Steel Valley families choose Tradehaven</h2>
        <p class="lede">A vocational campus that treats shop blocks, safety certifications, apprenticeship intake, and employer events as one student record — not disconnected shop binders.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shop hours with safety-first logs</h3>
                <p>Tool checkouts and PPE flags sync before lab doors open.</p>
            </div>
            <div class="panel">
                <h3>Apprenticeships with employer context</h3>
                <p>Placement coordinators see shop grades and attendance on one timeline.</p>
            </div>
            <div class="panel">
                <h3>Industry nights that surface real slots</h3>
                <p>Employer fairs publish apprenticeship counts families can bookmark.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tradehaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>934</strong> Shop students</div>
                    <div class="metric"><strong>$980k</strong> Program pipeline</div>
                    <div class="metric"><strong>36</strong> Apprentice slots open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
