@extends('layouts.app')

@section('title', 'Nourishline Lactation')
@section('meta_description', 'Home visits, weighted feeds, and pump plans for Portland families — feeding care that stays documented from first latch to follow-up.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nourishline<br>Lactation</h1>
        <p>Home visits, weighted feeds, and pump plans for Portland families — feeding care that stays documented from first latch to follow-up.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a lactation visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View consult services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nourishline provides prenatal consults, home IBCLC visits, weighted feeds, pump planning, tongue-tie referral coordination, and telehealth follow-ups across Metro Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['home-ibclc-visit','Home IBCLC Visit','Latch assessment with a written care plan.','https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80'],
                ['weighted-feed-visit','Weighted Feed Visit','Transfer numbers documented for follow-up.','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
                ['pump-plan-consult','Pump Plan Consult','Return-to-work pumping that fits real hours.','https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland families choose Nourishline</h2>
        <p class="lede">IBCLC care that respects sleep-deprived reality — clear latch plans, pump schedules, and follow-ups that actually happen.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Weighted feed clarity</h3>
                <p>Transfer numbers and latch notes live on the visit so overnight decisions are calmer.</p>
            </div>
            <div class="panel">
                <h3>Pump plans that fit work</h3>
                <p>Return-to-work pumping schedules are practical, not theoretical.</p>
            </div>
            <div class="panel">
                <h3>ERP-run home routes</h3>
                <p>Visits, kits, and invoices sync so families get one clean care record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nourishline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open visits</div>
                    <div class="metric"><strong>$48k</strong> Pipeline</div>
                    <div class="metric"><strong>26</strong> Visit kits</div>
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
