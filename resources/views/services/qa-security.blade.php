@extends('layouts.app')

@section('title', 'Quality Assurance & Security Audits')

@section('content')
<section class="service-page">
    <div class="service-hero">
        <h1>Quality Assurance & Security Audits</h1>
        <p>
            We ensure your product is secure, stable, and ready
            for production with rigorous testing practices.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <span class="icon">🧪</span>
            <h3>Unit & Integration Testing</h3>
            <p>Automated and manual testing workflows.</p>
        </div>

        <div class="service-box">
            <span class="icon">🛡️</span>
            <h3>Security Audits</h3>
            <p>Vulnerability & penetration testing.</p>
        </div>

        <div class="service-box">
            <span class="icon">✅</span>
            <h3>Quality Control</h3>
            <p>Bug-free and stable releases.</p>
        </div>

        <div class="service-box">
            <span class="icon">🚀</span>
            <h3>Launch Readiness</h3>
            <p>Pre-launch QA & monitoring.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Ensure Product Quality</a>
    </div>
</section>
@endsection
