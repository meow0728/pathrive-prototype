{{-- DRAFT (Person 2). Public training announcements + completed showcase.
     Replaces the old trainings-public.php (which used HARDCODED data) with DB-driven rows.
     Expects: $announcements, $showcase, $categories. --}}
@extends('layouts.public')

@section('title', 'Training Programs — PAThrive')

@section('content')
<section class="hero">
    <span class="eyebrow">Extension Training Programs</span>
    <h1>Training Programs</h1>
    <p>Free community trainings by the College of Industrial Technology, SLSU.</p>
</section>

<div class="filter-bar">
    <a href="{{ route('public.trainings') }}"
       class="pill {{ request('category') ? '' : 'active' }}">All</a>
    @foreach ($categories as $category)
        <a href="{{ route('public.trainings', ['category' => $category]) }}"
           class="pill {{ request('category') === $category ? 'active' : '' }}">{{ $category }}</a>
    @endforeach
</div>

<section>
    <h2>Upcoming &amp; Ongoing Trainings</h2>
    <div class="grid">
        @forelse ($announcements as $training)
            <div class="card">
                <div class="card-body">
                    <span class="card-cat">{{ $training->area }}</span>
                    <h3 class="card-title">{{ $training->title }}</h3>
                    <p class="card-desc">{{ \Illuminate\Support\Str::limit($training->description, 160) }}</p>
                    <div class="card-meta">
                        <span class="meta-item">&#128197; {{ $training->date_start?->format('M d, Y') ?? 'TBA' }}</span>
                        <span class="meta-item">&#128101; {{ $training->participants_count }} / {{ $training->target_participants }} slots</span>
                    </div>
                    <div class="card-foot">
                        <span class="badge badge-{{ strtolower($training->status) }}">{{ $training->status }}</span>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Register Interest</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="empty-state">No announcements right now — check back soon.</p>
        @endforelse
    </div>
</section>

<section style="margin-top:48px">
    <h2>Completed Trainings</h2>
    <p class="section-sub">A look at recent programs delivered to our partner communities.</p>
    <div class="grid">
        @forelse ($showcase as $training)
            <div class="card">
                <div class="card-body">
                    <span class="card-cat">{{ $training->area }}</span>
                    <h3 class="card-title">{{ $training->title }}</h3>
                    <div class="card-meta">
                        <span class="meta-item">&#128197; Completed {{ $training->date_end?->format('M Y') }}</span>
                        <span class="meta-item">&#128101; {{ $training->participants_count }} participants</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="empty-state">Completed trainings will be showcased here.</p>
        @endforelse
    </div>
</section>
@endsection
