@extends('layouts.app')

@section('title', 'Cloud Infrastructure & DevOps')

@section('content')
<section class="service-page">
    <div class="service-hero">
        <h1>Cloud Infrastructure & DevOps</h1>
        <p>
            We automate deployments and manage scalable, secure cloud
            infrastructure to ensure high availability and performance.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <span class="icon">☁️</span>
            <h3>Cloud Platforms</h3>
            <p>AWS, Azure & Google Cloud infrastructure management.</p>
        </div>

        <div class="service-box">
            <span class="icon">⚙️</span>
            <h3>CI / CD Pipelines</h3>
            <p>Automated builds, testing & deployments.</p>
        </div>

        <div class="service-box">
            <span class="icon">📦</span>
            <h3>Containerization</h3>
            <p>Docker-based environments for consistency.</p>
        </div>

        <div class="service-box">
            <span class="icon">📈</span>
            <h3>Scalability & Monitoring</h3>
            <p>Auto-scaling, logging & performance monitoring.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Discuss DevOps Strategy</a>
    </div>
</section>
@endsection
