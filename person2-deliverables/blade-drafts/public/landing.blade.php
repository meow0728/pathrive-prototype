{{-- DRAFT (Person 2). Public landing page — content structure ported from eclandingpage.php.
     Uses a separate guest layout (layouts.public): dark navy top nav with Login / Register buttons,
     no sidebar. Expects: $stats, $featured. --}}
@extends('layouts.public')

@section('title', 'PAThrive — CIT Extension Training Management')

@section('content')
<section class="hero">
    <span class="eyebrow">CIT Extension Program &middot; SLSU Lucban</span>
    <h1>Empowering Communities Through Skills Training</h1>
    <p>
        PAThrive is the extension training management platform of the College of Industrial
        Technology, Southern Luzon State University — connecting out-of-school youth, displaced
        workers, solo parents, farmers, and retirees with free livelihood training programs.
    </p>
    <div class="hero-actions">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Join a Training</a>
        <a href="{{ route('public.trainings') }}" class="btn btn-outline btn-lg">Browse Programs</a>
    </div>
</section>

<section class="stats-row">
    <div class="stat-box">
        <div class="stat-num">{{ number_format($stats['trainings']) }}</div>
        <div class="stat-lbl">Training Programs</div>
    </div>
    <div class="stat-box">
        <div class="stat-num">{{ number_format($stats['beneficiaries']) }}+</div>
        <div class="stat-lbl">Target Beneficiaries</div>
    </div>
    <div class="stat-box">
        <div class="stat-num">{{ number_format($stats['completed']) }}</div>
        <div class="stat-lbl">Completed Trainings</div>
    </div>
</section>

<section class="featured">
    <h2>Featured Trainings</h2>
    <div class="grid">
        @forelse ($featured as $training)
            <div class="card">
                <div class="card-body">
                    <span class="card-cat">{{ $training->area }}</span>
                    <h3 class="card-title">{{ $training->title }}</h3>
                    <p class="card-desc">{{ \Illuminate\Support\Str::limit($training->description, 140) }}</p>
                    <div class="card-meta">
                        <span>{{ $training->date_start?->format('M d, Y') ?? 'Schedule TBA' }}</span>
                        <span class="badge badge-{{ strtolower($training->status) }}">{{ $training->status }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="empty-state">Training announcements coming soon.</p>
        @endforelse
    </div>
    <a href="{{ route('public.trainings') }}" class="btn btn-outline">View All Programs</a>
</section>

<section class="how-it-works">
    <h2>How It Works</h2>
    <ol class="steps">
        <li><strong>Browse</strong> — explore upcoming training announcements.</li>
        <li><strong>Register</strong> — create a free beneficiary account.</li>
        <li><strong>Train</strong> — attend sessions; attendance is tracked for your certificate.</li>
        <li><strong>Thrive</strong> — apply your new skills for livelihood and employment.</li>
    </ol>
</section>

<section class="cta-band">
    <h2>Have questions?</h2>
    <a href="{{ route('public.contact') }}" class="btn btn-primary">Contact the Extension Office</a>
</section>
@endsection
