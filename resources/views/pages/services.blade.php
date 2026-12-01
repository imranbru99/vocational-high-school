@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tradehaven offers shop tours, trade pathway planning, shop safety certifications, apprenticeship intake, job placement coaching, and industry showcase events across the Steel Valley.</p>
        <div class="grid-3">
            @foreach([
                ['shop-tour','Shop Tour','https://images.unsplash.com/photo-1504914039237-892dcc534a7d?auto=format&fit=crop&w=1600&q=80'],
                ['trade-pathways','Trade Pathways','https://images.unsplash.com/photo-1581092162383-8987c1d20f2c?auto=format&fit=crop&w=1600&q=80'],
                ['shop-safety-cert','Shop Safety Certification','https://images.unsplash.com/photo-1504306190776-6a8b3a94e222?auto=format&fit=crop&w=1600&q=80'],
                ['apprenticeship-intake','Apprenticeship Intake','https://images.unsplash.com/photo-1621906340657-45994215f451?auto=format&fit=crop&w=1600&q=80'],
                ['job-placement','Job Placement Coaching','https://images.unsplash.com/photo-1581091226037-6dc5bc6095e8?auto=format&fit=crop&w=1600&q=80'],
                ['industry-showcase','Industry Showcase','https://images.unsplash.com/photo-1531482617180-e2c3d7e6571c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
