@extends('layouts.app')

@section('content')

<main class="main">

    <!-- Hero Section -->
    <div class="about-hero dark-background" style="background-image: url('{{ asset('assets/img/hero-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">Our Services</h1>
            <p class="lead mx-auto">Comprehensive digital solutions engineered for your success.</p>
            
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">Services</li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Featured Services Section -->
    <section id="featured" class="featured section dark-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Why Choose Softdap?</h2>
            <p>We combine technical expertise with creative innovation to deliver products that stand out.</p>
        </div>

        <div class="container">
            <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-display"></i>
                        <h3>Bespoke Web Development</h3>
                        <p>We build fast, secure, and responsive web applications (SaaS, eCommerce, Portals) using modern frameworks like Laravel, React, and Vue.js.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-phone"></i>
                        <h3>Native & Hybrid Apps</h3>
                        <p>Crafting high-performance mobile experiences for iOS and Android platforms, ensuring seamless functionality and engaging UI/UX design.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-server"></i>
                        <h3>Cloud & DevOps</h3>
                        <p>Expert cloud architecture (AWS, Azure, GCP) setup, DevOps implementation, and continuous integration/delivery (CI/CD) pipelines.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-shield-check"></i>
                        <h3>Cybersecurity</h3>
                        <p>Proactive security audits and implementation of best practices to ensure your digital assets are protected against modern threats.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-bar-chart-line"></i>
                        <h3>Data Analytics</h3>
                        <p>Transforming raw data into actionable insights with advanced analytics and visualization tools to drive informed business decisions.</p>
                    </div>
                </div>

                 <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <i class="bi bi-headset"></i>
                        <h3>24/7 Support</h3>
                        <p>Dedicated support teams ensuring your critical systems are always up and running with minimal downtime.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq section dark-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Frequently Asked Questions</h2>
            <p>Common questions about our development process and services.</p>
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-container">
                        
                        <div class="faq-item faq-active">
                            <h3>How do you ensure project quality?</h3>
                            <div class="faq-content">
                                <p>We follow strict Agile methodologies with continuous testing (CI/CD) and regular client feedback loops to ensure the final product meets all requirements.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>

                        <div class="faq-item">
                            <h3>What technologies do you use?</h3>
                            <div class="faq-content">
                                <p>We stack includes Laravel, Node.js, Python for backend; React, Vue.js for frontend; and AWS/Azure for cloud infrastructure.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>

                        <div class="faq-item">
                            <h3>Do you provide post-launch support?</h3>
                            <div class="faq-content">
                                <p>Yes, we offer various support and maintenance packages to ensure your application stays updated and secure after launch.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>

                         <div class="faq-item">
                            <h3>Can you help with digital transformation?</h3>
                            <div class="faq-content">
                                <p>Absolutely. We specialize in modernizing legacy systems and digitizing business processes to improve efficiency and scalability.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

@endsection
