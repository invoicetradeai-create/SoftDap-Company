@extends('layouts.app')

@section('content')

<main class="main">

    <!-- Hero Section -->
    <div class="about-hero dark-background" style="background-image: url('{{ asset('assets/img/hero-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">Contact Us</h1>
            <p class="lead mx-auto">We'd love to hear from you. Let's start a conversation.</p>
            
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">Contact</li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="contact section dark-background">
        <div class="container section-title" data-aos="fade-up">
            <h2>Get in Touch</h2>
            <p>Have a project in mind or want to learn more about our services?</p>
        </div>

        <div class="container" data-aos="fade" data-aos-delay="100">
            <div class="row gy-4">

                <div class="col-lg-4">
                 

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                        <i class="bi bi-telephone flex-shrink-0"></i>
                        <div>
                            <h3>Call Us</h3>
                            <p>+92 334 3207049</p>
                        </div>
                    </div>

                    <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                        <i class="bi bi-envelope flex-shrink-0"></i>
                        <div>
                            <h3>Email Us</h3>
                            <p>info@softdap.com</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    
                    <!-- Success Message -->
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="padding: 15px; border-radius: 8px;">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    
                    <!-- Error Message -->
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="padding: 15px; border-radius: 8px;">
                        <strong>Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    
                    <!-- Validation Errors -->
                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="padding: 15px; border-radius: 8px;">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    
                    <!-- Debug: Check if session works -->
                    @php
                        // Debugging ke liye (baad mein remove kar dena)
                        if(session()->has('success')) {
                            \Log::info('Success message exists: ' . session('success'));
                        }
                    @endphp

                    <!-- Contact Form -->
                    <form action="{{ route('contact.store') }}" method="POST" data-aos="fade-up" data-aos-delay="200">
                        @csrf
                        
                        <div class="row gy-4">
                            
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" 
                                       placeholder="Your Name" 
                                       value="{{ old('name') }}" 
                                       required>
                            </div>

                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email" 
                                       placeholder="Your Email" 
                                       value="{{ old('email') }}" 
                                       required>
                            </div>

                            <div class="col-md-12">
                                <input type="text" class="form-control" name="subject" 
                                       placeholder="Subject" 
                                       value="{{ old('subject') }}" 
                                       required>
                            </div>

                            <div class="col-md-12">
                                <textarea class="form-control" name="message" rows="6" 
                                          placeholder="Message" 
                                          required>{{ old('message') }}</textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn btn-primary px-5 py-2">Send Message</button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</main>

@endsection