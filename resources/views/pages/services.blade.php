@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prlcrest offers Physics Research Skills Diagnostic, Instrumentation Methods Coaching, Publication Peer Review Block, Navrangpura Lab Studio, Graduate Astrophysics Cohort, and Laboratory Head Progress Review across Ahmedabad, Navrangpura, Gandhinagar, Science City & Greater Gujarat.</p>
        <div class="grid-3">
            @foreach([
                ['physics-research-skills-diagnostic','Physics Research Skills Diagnostic','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['instrumentation-methods-coaching','Instrumentation Methods Coaching','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['publication-peer-review-block','Publication Peer Review Block','https://images.unsplash.com/photo-1484313111201-164be2a2a851?auto=format&fit=crop&w=1600&q=80'],
                ['navrangpura-lab-studio','Navrangpura Lab Studio','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-astrophysics-cohort','Graduate Astrophysics Cohort','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['laboratory-head-progress-review','Laboratory Head Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
