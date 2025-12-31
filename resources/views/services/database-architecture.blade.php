@extends('layouts.app')

@section('title', 'Database Architecture & Optimization')

@section('content')
<section class="service-page">
    <div class="service-hero">
        <h1>Database Architecture & Optimization</h1>
        <p>
            We design and optimize databases for speed, reliability,
            and large-scale data handling.
        </p>
    </div>

    <div class="service-grid">
        <div class="service-box">
            <span class="icon">🗄️</span>
            <h3>Relational Databases</h3>
            <p>MySQL & PostgreSQL schema design.</p>
        </div>

        <div class="service-box">
            <span class="icon">📊</span>
            <h3>NoSQL Solutions</h3>
            <p>MongoDB for flexible & scalable data.</p>
        </div>

        <div class="service-box">
            <span class="icon">⚡</span>
            <h3>Query Optimization</h3>
            <p>Indexing & performance tuning.</p>
        </div>

        <div class="service-box">
            <span class="icon">🔐</span>
            <h3>Data Integrity</h3>
            <p>Backup strategies & data security.</p>
        </div>
    </div>

    <div class="service-cta">
        <a href="/contact" class="btn-primary">Optimize Your Database</a>
    </div>
</section>
@endsection
