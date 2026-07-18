{{-- DRAFT (Person 2). Public contact page: info cards + message form.
     POST route needs middleware('throttle:5,1'). Includes honeypot field ("website"). --}}
@extends('layouts.public')

@section('title', 'Contact — PAThrive')

@section('content')
<section class="hero">
    <span class="eyebrow">Get in Touch</span>
    <h1>Contact the Extension Office</h1>
</section>

<div class="contact-grid">
    @foreach ([
        ['Address', 'College of Industrial Technology, SLSU Main Campus, Lucban, Quezon'],
        ['Email', 'cit.extension@slsu.edu.ph'],
        ['Phone', '(042) 540-XXXX'],
        ['Office Hours', 'Monday – Friday, 8:00 AM – 5:00 PM'],
    ] as [$label, $value])
        <div class="contact-card">
            <div class="contact-lbl">{{ $label }}</div>
            <div class="contact-val">{{ $value }}</div>
        </div>
    @endforeach
</div>

<section class="contact-form-section">
    <h2>Send a Message</h2>
    <p class="section-sub">Fill out the form and the Extension Coordinator will get back to you.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('public.contact.send') }}" class="contact-form">
        @csrf

        {{-- Honeypot: hidden from humans; the validator rejects any value here --}}
        <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Subject *</label>
            <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                   value="{{ old('subject') }}" required>
            @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label class="form-label">Message *</label>
            <textarea name="message" rows="5" class="form-control @error('message') is-invalid @enderror"
                      required>{{ old('message') }}</textarea>
            @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</section>
@endsection
