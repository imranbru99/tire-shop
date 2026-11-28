@extends('layouts.app')

@section('title', 'Treadforge Tire Co')
@section('meta_description', 'Detroit tire techs who stock by size, torque to spec, and schedule alignments — so winter swaps and fleet mounts do not wait on a mystery warehouse shelf.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Treadforge<br>Tire Co</h1>
        <p>Detroit tire techs who stock by size, torque to spec, and schedule alignments — so winter swaps and fleet mounts do not wait on a mystery warehouse shelf.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a tire appointment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse tire services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Treadforge sells and mounts tires, balances wheels, performs alignments, runs seasonal swaps, replaces TPMS sensors, and supports fleet tire programs across Metro Detroit.</p>
        <div class="grid-3">
            @foreach([
                ['tire-sale-mount','Tire Sale & Mount','Size-checked mounts with torque logs.','https://images.unsplash.com/photo-1558618047-f4b511bdf0e6?auto=format&fit=crop&w=1600&q=80'],
                ['alignment-service','Alignment Service','Printouts attached to the RO.','https://images.unsplash.com/photo-1578844251758-2f71daec7b73?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-tire-swap','Seasonal Tire Swap','Labeled winter/summer set changes.','https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Metro Detroit rolls with Treadforge</h2>
        <p class="lede">A tire shop that treats size inventory, TPMS, and alignment printouts as one system.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Stock by size, not hope</h3>
                <p>SKU counts match the rack before you arrive.</p>
            </div>
            <div class="panel">
                <h3>Torque & TPMS logged</h3>
                <p>Specs and sensor IDs sit on the RO.</p>
            </div>
            <div class="panel">
                <h3>Alignment on the calendar</h3>
                <p>Printouts attach before you leave the lot.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Treadforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Mounts today</div>
                    <div class="metric"><strong>$128k</strong> Tire pipeline</div>
                    <div class="metric"><strong>3</strong> Align racks</div>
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
