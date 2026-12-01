@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ciferidge offers Aquaculture Skills Diagnostic, Stock Assessment Coaching, Marine Policy Review Block, Versova Lab Studio, Graduate Fisheries Cohort, and Program Director Progress Review across Mumbai, Versova, Navi Mumbai, Thane & Western Coast.</p>
        <div class="grid-3">
            @foreach([
                ['aquaculture-skills-diagnostic','Aquaculture Skills Diagnostic','https://images.unsplash.com/photo-1544551763-77af148f1d7b?auto=format&fit=crop&w=1600&q=80'],
                ['stock-assessment-coaching','Stock Assessment Coaching','https://images.unsplash.com/photo-1490730141103-9a144238a2d2?auto=format&fit=crop&w=1600&q=80'],
                ['marine-policy-review-block','Marine Policy Review Block','https://images.unsplash.com/photo-1559339352-11d03550b852?auto=format&fit=crop&w=1600&q=80'],
                ['versova-lab-studio','Versova Lab Studio','https://images.unsplash.com/photo-1508739773-c2ccced871c8?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-fisheries-cohort','Graduate Fisheries Cohort','https://images.unsplash.com/photo-1519907925943-3731ce02d0a2?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
