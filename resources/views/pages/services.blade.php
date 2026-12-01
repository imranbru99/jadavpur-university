@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jadavpurforge offers Bengal Scholar Skills Diagnostic, STEM Research Coaching, Literature Survey Review Block, Salt Lake Lab Studio, Graduate Bengal Cohort, and PI Progress Review across Kolkata, Salt Lake, Howrah, South 24 Parganas & Bengal Metro.</p>
        <div class="grid-3">
            @foreach([
                ['bengal-scholar-skills-diagnostic','Bengal Scholar Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6aabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['stem-research-coaching','STEM Research Coaching','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['literature-survey-review-block','Literature Survey Review Block','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['salt-lake-lab-studio','Salt Lake Lab Studio','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-bengal-cohort','Graduate Bengal Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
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
