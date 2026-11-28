@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nourishline provides prenatal consults, home IBCLC visits, weighted feeds, pump planning, tongue-tie referral coordination, and telehealth follow-ups across Metro Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['prenatal-consult','Prenatal Consult','https://images.unsplash.com/photo-1555252333-9f8e92e65df9?auto=format&fit=crop&w=1600&q=80'],
                ['home-ibclc-visit','Home IBCLC Visit','https://images.unsplash.com/photo-1515488042361-ee00e0ddd4e4?auto=format&fit=crop&w=1600&q=80'],
                ['weighted-feed-visit','Weighted Feed Visit','https://images.unsplash.com/photo-1492725764893-90b379c2b6e7?auto=format&fit=crop&w=1600&q=80'],
                ['pump-plan-consult','Pump Plan Consult','https://images.unsplash.com/photo-1566004100631-35d015d6a491?auto=format&fit=crop&w=1600&q=80'],
                ['tongue-tie-referral-coord','Tongue-Tie Referral Coord','https://images.unsplash.com/photo-1544126592-80774272354e?auto=format&fit=crop&w=1600&q=80'],
                ['telehealth-follow-up','Telehealth Follow-Up','https://images.unsplash.com/photo-1476703993599-003809670a39?auto=format&fit=crop&w=1600&q=80'],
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
