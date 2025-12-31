@extends('layouts.app')

@section('title', 'Frontend Development Services')

@section('content')
<section class="service-page frontend-service">
    <div class="service-hero">
        <h1>Modern Frontend Architecture</h1>
        <p>
            We craft visually stunning, high-performance user interfaces
            using modern frontend technologies focused on UX and scalability.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <i class="icon">⚡</i>
            <h3>Fast & Responsive UI</h3>
            <p>Optimized layouts with pixel-perfect responsiveness.</p>
        </div>

        <div class="service-box">
            <i class="icon">🎨</i>
            <h3>Modern UI Frameworks</h3>
            <p>React & Vue powered interfaces with smooth UX.</p>
        </div>

        <div class="service-box">
            <i class="icon">✨</i>
            <h3>Animations & Interactions</h3>
            <p>Subtle animations that enhance user engagement.</p>
        </div>

        <div class="service-box">
            <i class="icon">📱</i>
            <h3>Responsive Design</h3>
            <p>Perfect layouts for desktop, tablet & mobile.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Build a Stunning UI</a>
    </div>
</section>

@endsection
