@extends('layouts.app')

@section('title', 'Backend Development Services')

@section('content')
<section class="service-page mobile-service">
    <div class="service-hero">
        <h1>Native & Cross-Platform Mobile Apps</h1>
        <p>
            We build high-quality mobile applications that deliver smooth
            performance and outstanding user experience across platforms.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <span class="icon">🤖</span>
            <h3>Android Development</h3>
            <p>High-performance apps tailored for Android devices.</p>
        </div>

        <div class="service-box">
            <span class="icon">🍎</span>
            <h3>iOS Development</h3>
            <p>Elegant, secure & fast apps for Apple ecosystem.</p>
        </div>

        <div class="service-box">
            <span class="icon">🔁</span>
            <h3>Cross-Platform Apps</h3>
            <p>Single codebase apps with native-like performance.</p>
        </div>

        <div class="service-box">
            <span class="icon">🔗</span>
            <h3>API Integration</h3>
            <p>Seamless backend connectivity & data sync.</p>
        </div>

        <div class="service-box">
            <span class="icon">⚡</span>
            <h3>Performance Optimization</h3>
            <p>Fast load times & smooth interactions.</p>
        </div>

        <div class="service-box">
            <span class="icon">🛠️</span>
            <h3>Maintenance & Support</h3>
            <p>Ongoing updates, bug fixes & improvements.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Discuss Your Mobile App</a>
    </div>
</section>


@endsection