@extends('layouts.app')

@section('content')

<main class="main">

    <!-- Hero Section -->
    <div class="about-hero dark-background" style="background-image: url('{{ asset('assets/img/hero-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">Our Pricing</h1>
            <p class="lead mx-auto">Transparent, flexible plans designed to scale with your business.</p>
            
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">Pricing</li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Pricing Section -->
    <section id="pricing" class="pricing section dark-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Choose Your Plan</h2>
            <p>Select the perfect package for your project requirements.</p>
        </div>

        <div class="container" data-aos="zoom-in" data-aos-delay="100">
            <div class="row g-4 justify-content-center">
                
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-item">
                        <h3>Starter</h3>
                        <div class="icon">
                            <i class="bi bi-box"></i>
                        </div>
                        <h4><sup>$</sup>499<span> / project</span></h4>
                        <ul>
                            <li><i class="bi bi-check"></i> <span>Basic Web Presence</span></li>
                            <li><i class="bi bi-check"></i> <span>Responsive Design</span></li>
                            <li><i class="bi bi-check"></i> <span>CMS Integration</span></li>
                            <li class="na"><i class="bi bi-x"></i> <span>Custom API Development</span></li>
                            <li class="na"><i class="bi bi-x"></i> <span>Priority Support</span></li>
                        </ul>
                        <div class="text-center"><a href="#contact" class="buy-btn">Get Started</a></div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="pricing-item featured">
                        <h3>Professional</h3>
                        <div class="icon">
                            <i class="bi bi-rocket"></i>
                        </div>
                        <h4><sup>$</sup>999<span> / project</span></h4>
                        <ul>
                            <li><i class="bi bi-check"></i> <span>Advanced Web Application</span></li>
                            <li><i class="bi bi-check"></i> <span>E-commerce Integration</span></li>
                            <li><i class="bi bi-check"></i> <span>SEO Optimization</span></li>
                            <li><i class="bi bi-check"></i> <span>Basic API Integration</span></li>
                            <li><i class="bi bi-check"></i> <span>Email Support</span></li>
                        </ul>
                        <div class="text-center"><a href="#contact" class="buy-btn">Get Started</a></div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="pricing-item">
                        <h3>Enterprise</h3>
                        <div class="icon">
                            <i class="bi bi-send"></i>
                        </div>
                        <h4><sup>$</sup>1999<span> / project</span></h4>
                        <ul>
                            <li><i class="bi bi-check"></i> <span>Custom Software Solution</span></li>
                            <li><i class="bi bi-check"></i> <span>Scalable Cloud Architecture</span></li>
                            <li><i class="bi bi-check"></i> <span>Mobile App (iOS/Android)</span></li>
                            <li><i class="bi bi-check"></i> <span>24/7 Priority Support</span></li>
                            <li><i class="bi bi-check"></i> <span>Dedicated Project Manager</span></li>
                        </ul>
                        <div class="text-center"><a href="#contact" class="buy-btn">Contact Sales</a></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

@endsection