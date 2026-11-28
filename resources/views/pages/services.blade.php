@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Treadforge sells and mounts tires, balances wheels, performs alignments, runs seasonal swaps, replaces TPMS sensors, and supports fleet tire programs across Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['tire-sale-mount','Tire Sale & Mount','https://images.unsplash.com/photo-1558618047-f4b511bdf0e6?auto=format&fit=crop&w=1600&q=80'],
                ['wheel-balancing','Wheel Balancing','https://images.unsplash.com/photo-1578844251758-2f71daec7b73?auto=format&fit=crop&w=1600&q=80'],
                ['alignment-service','Alignment Service','https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-tire-swap','Seasonal Tire Swap','https://images.unsplash.com/photo-1511919884226-fd3cad34687c?auto=format&fit=crop&w=1600&q=80'],
                ['tpms-sensor-service','TPMS Sensor Service','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['fleet-tire-program','Fleet Tire Program','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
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
