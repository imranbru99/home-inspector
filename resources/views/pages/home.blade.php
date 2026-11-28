@extends('layouts.app')

@section('title', 'Sightline Home Inspect')
@section('meta_description', 'Charlotte inspections with systems checklists, thermal notes where useful, and photo-tagged reports — pre-purchase and new-build reviews tracked so agents and buyers stay on the same page.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sightline<br>Home Inspect</h1>
        <p>Charlotte inspections with systems checklists, thermal notes where useful, and photo-tagged reports — pre-purchase and new-build reviews tracked so agents and buyers stay on the same page.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View inspection types</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sightline offers pre-purchase inspections, new-construction phase checks, 11-month warranty reviews, rental turnovers, commercial light reviews, and re-inspections across Metro Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['pre-purchase-inspection','Pre-Purchase Inspection','Photo-tagged systems reports.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['new-construction-phase','New-Construction Phase','Pre-drywall and final walks.','https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?auto=format&fit=crop&w=1600&q=80'],
                ['eleven-month-warranty','11-Month Warranty','Reviews before warranty closes.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte books Sightline</h2>
        <p class="lede">Inspectors who publish access needs, report timing, and specialty add-ons before anyone leaves for the property.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo-rich reports</h3>
                <p>Findings are tagged to rooms so repair talks stay specific.</p>
            </div>
            <div class="panel">
                <h3>Clear add-ons</h3>
                <p>Radon, sewer scope referrals, and re-inspections are priced up front.</p>
            </div>
            <div class="panel">
                <h3>ERP-run calendar</h3>
                <p>Appointments, invoices, and follow-ups live in one ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sightline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> This week</div>
                    <div class="metric"><strong>$64k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Reports due</div>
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
