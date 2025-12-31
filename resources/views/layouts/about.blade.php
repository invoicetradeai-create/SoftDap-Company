@extends('layouts.app')

@section('content')

<main class="main">

    <!-- Hero Section -->
    <div class="about-hero dark-background" style="background-image: url('{{ asset('assets/img/page-title-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">About Softdap</h1>
            <p class="lead mx-auto">Transforming innovative ideas into scalable, efficient, digital realities.</p>
            
               <nav class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">About Us</li>
                </ul>
            </nav>
            
        </div>
    </div>

    <!-- Who We Are Section -->
    <section id="who-we-are" class="section">
        <div class="container" data-aos="fade-up">
            <div class="row gx-5 align-items-center justify-content-between">
                <div class="col-lg-5 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">
                    <div class="position-relative">
                        <img src="{{ asset('assets/img/coding visual.png') }}" onerror="this.src='{{ asset('assets/img/futuristic city office night.jpg') }}'" class="img-fluid rounded-4 shadow-lg" alt="Our Office">
                        <!-- <div class="position-absolute bottom-0 start-0 bg-primary p-4 rounded-end-4 text-white d-none d-md-block" style="opacity: 0.9; max-width: 250px;">
                            <p class="mb-0 fw-bold">"Code is not just syntax, it's the language of the future."</p>
                        </div> -->
                    </div>
                </div>
                
                <div class="col-lg-6 order-1 order-lg-2 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="200">
                    <span class="text-primary fw-bold text-uppercase d-block mb-2">Who We Are</span>
                    <h2 class="display-6 fw-bold mb-4 text-white">Driving Digital Transformation</h2>
                    <p class="lead text-white-50 mb-4">
                        SoftDAB (Software Developer Application Program) is more than just a software house; we are your strategic partner in digital innovation. We specialize in building robust, scalable architectures that stand the test of time.     </p>
                    <p class="mb-4 text-white-50">
                        From startups to enterprises, we help businesses unlock their true potential through cutting-edge technology. 
                        our team of certified architects and engineers are dedicated to excellence, ensuring every line of code 
                        contributes to your business growth.
                    </p>
                    
                    <div class="row g-4 mt-3">
                         <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-primary fs-4 me-3"></i>
                                <span class="fw-semibold">Certified Experts</span>
                            </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-primary fs-4 me-3"></i>
                                <span class="fw-semibold">24/7 Support</span>
                            </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-primary fs-4 me-3"></i>
                                <span class="fw-semibold">Agile Methodology</span>
                            </div>
                         </div>
                         <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-primary fs-4 me-3"></i>
                                <span class="fw-semibold">Cloud Native</span>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values Cards -->
    <section id="values" class="section dark-background">
        <div class="container centered-title text-center mb-5" data-aos="fade-up">
            <span class="text-primary fw-bold text-uppercase">Our Core Values</span>
            <h2 class="fw-bold text-white">Why Choose Softdap?</h2>
        </div>

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="about-card text-center">
                        <i class="bi bi-lightning-charge"></i>
                        <h3>Fast & Agile</h3>
                        <p>We embrace iterative development to deliver high-quality software faster, adapting seamlessly to your needs.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="about-card text-center">
                        <i class="bi bi-shield-lock"></i>
                        <h3>Secure by Design</h3>
                        <p>Security is not an afterthought. We implement robust protocols to protect your data and infrastructure.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="about-card text-center">
                        <i class="bi bi-graph-up-arrow"></i>
                        <h3>Scalable Growth</h3>
                        <p>Our solutions are built to grow with you. Future-proof architectures that handle increased load effortlessly.</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="about-card text-center">
                        <i class="bi bi-people"></i>
                        <h3>Client Centric</h3>
                        <p>Your success is our success. We maintain transparent communication and dedicated support throughout.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Stats Section (Startup Realistic) -->
<section id="stats" class="section dark-background pt-0">
    <div class="container" data-aos="fade-up">
        <div class="row gy-4 justify-content-center">
            <div class="col-lg-10">
                <div class="row gy-4 bg-surface p-4 rounded-4 border border-white-10" style="background: rgba(255,255,255,0.02);">
                   <div class="col-6 col-md-3 text-center border-end border-white-10">
    <span class="display-5 fw-bold text-primary">24/7</span>
    <p class="mb-0 text-white-50 small text-uppercase">Support</p>
</div>
<div class="col-6 col-md-3 text-center border-end border-white-10">
    <span data-purecounter-start="0" data-purecounter-end="6" data-purecounter-duration="1.5" data-purecounter-suffix="+" class="purecounter display-5 fw-bold text-primary">0</span>
    <p class="mb-0 text-white-50 small text-uppercase">Team Members</p>
</div>
<div class="col-6 col-md-3 text-center border-end border-white-10">
    <span data-purecounter-start="0" data-purecounter-end="100" data-purecounter-duration="1.5" data-purecounter-suffix="%" class="purecounter display-5 fw-bold text-primary">0</span>
    <p class="mb-0 text-white-50 small text-uppercase">Quality Code</p>
</div>
<div class="col-6 col-md-3 text-center">
    <span data-purecounter-start="0" data-purecounter-end="1" data-purecounter-duration="1.5" data-purecounter-suffix="+" class="purecounter display-5 fw-bold text-primary">0</span>
    <p class="mb-0 text-white-50 small text-uppercase">Active Project</p>
</div>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

@endsection