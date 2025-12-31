@extends('layouts.app')

@section('title', 'Backend Development Services')

@section('content')
<section class="service-page backend-service">
    <div class="service-hero">
        <h1>Robust Backend Engineering</h1>
        <p>
            We architect secure, scalable, and high-performance backend
            systems using Laravel for enterprise and SaaS platforms.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <span class="icon">🧠</span>
            <h3>Laravel API Development</h3>
            <p>Secure REST & JSON APIs built for performance.</p>
        </div>

        <div class="service-box">
            <span class="icon">🔐</span>
            <h3>Authentication & Security</h3>
            <p>Role-based access, JWT, OAuth & data protection.</p>
        </div>

        <div class="service-box">
            <span class="icon">🗄️</span>
            <h3>Database Optimization</h3>
            <p>Efficient queries, indexing & scalable schema design.</p>
        </div>

        <div class="service-box">
            <span class="icon">💳</span>
            <h3>Payment Integrations</h3>
            <p>Stripe, PayPal & custom payment workflows.</p>
        </div>

        <div class="service-box">
            <span class="icon">📊</span>
            <h3>Admin Dashboards</h3>
            <p>Powerful admin panels with analytics & controls.</p>
        </div>

        <div class="service-box">
            <span class="icon">🚀</span>
            <h3>Scalable Architecture</h3>
            <p>Built for growth, performance & reliability.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Start Your Backend Project</a>
    </div>
</section>

@endsection