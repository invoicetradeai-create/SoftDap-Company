@extends('layouts.app')
@section('content')
<!-- Google Fonts: Outfit -->
 <link rel="stylesheet" href="{{ asset('assets/css/blog-dark.css') }}">

<main class="main">

    <section id="hero" class="hero section dark-background">

        <!-- Unique Swiper Config for Hero -->
        <div class="swiper hero-swiper init-swiper" style="width: 100%; height: 100vh;">
            <script type="application/json" class="swiper-config">
            {
                "loop": true,
                "speed": 1000,
                "autoplay": {
                    "delay": 5000,
                    "disableOnInteraction": false
                },
                "effect": "fade",
                "fadeEffect": {
                    "crossFade": true
                },
                "pagination": {
                    "el": ".swiper-pagination",
                    "clickable": true
                },
                "navigation": {
                    "nextEl": ".swiper-button-next",
                    "prevEl": ".swiper-button-prev"
                }
            }
            </script>

            <div class="swiper-wrapper">

                <!-- Slide 1: Innovation -->
                <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('assets/img/futuristic city office night.jpg') }}');">
                    <div class="overlay-gradient"></div>
                    <div class="container h-100 d-flex flex-column justify-content-center text-center text-md-start">
                        <div class="row">
                            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                                <h2 class="animate-title">Building the <span class="highlight-text">Future</span> with Code</h2>
                                <p class="animate-text"> We build secure, scalable business systems using laravel and modern APIs. Custom software solutions engineered for scalability, security, and high performance. We turn your vision into a digital reality.</p>
                                <div class="d-flex justify-content-center justify-content-md-start animate-btn">
                                    <a href="about" class="btn-get-started me-3">Discover More</a>
                                    <a href="contact" class="btn-outline-light btn-get-started">Start a Project</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Mobile & Web -->
                <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('assets/img/person using tablet futuristic.jpg') }}');">
                    <div class="overlay-gradient"></div>
                    <div class="container h-100 d-flex flex-column justify-content-center text-center text-md-start">
                        <div class="row">
                            <div class="col-lg-8">
                                <h2 class="animate-title">Seamless <span class="highlight-text" style="color: linear-gradient(90deg, hsla(236, 100%, 8%, 1) 0%, hsla(211, 100%, 28%, 1) 100%);": linear-gradient(90deg,
  #02A0CF,
  #6EE7FF,
  #C5FCFF
);
">Digital</span> Experiences</h2>
                                <p class="animate-text">Responsive web applications and native mobile apps designed to engage users and drive business growth across all devices.</p>
                                <div class="d-flex justify-content-center justify-content-md-start animate-btn">
                                    <a href="Services" class="btn-get-started me-3">Our Services</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Cloud & Enterprise -->
                <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('assets/img/cloud.jpg') }}');">
                     <div class="overlay-gradient"></div>
                    <div class="container h-100 d-flex flex-column justify-content-center text-center text-md-start">
                        <div class="row">
                            <div class="col-lg-8">
                                <h2 class="animate-title">Powering Your <span class="highlight-text">Business Growth</span></h2>
                                <p class="animate-text">Secure, reliable cloud infrastructure and DevOps automation to ensure your business never stops running.</p>
                                <div class="d-flex justify-content-center justify-content-md-start animate-btn">
                                    <a href="contact" class="btn-get-started me-3">Contact Us</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Slider Controls -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>

    </section>
<section id="about" class="about section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-xl-center gy-5">
      <div class="col-xl-5 content">
        <h3>Our Story & Mission</h3>
        <h2>Driving Digital Transformation for Global Success.</h2>
        <p>Softdap is a full-service software house dedicated to turning innovative concepts into robust, scalable, and market-ready digital products. With a team of certified architects and engineers, we are committed to delivering excellence across the entire technology stack. We partner with businesses to unlock true growth through cutting-edge technology and strategic digital roadmaps.</p>
        <a href="#team" class="read-more"><span>Meet Our Team</span><i class="bi bi-arrow-right"></i></a>
      </div>
      
      <div class="col-xl-7">
        <div class="row gy-4 icon-boxes">
          
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box">
              <i class="bi bi-lightning-charge"></i> 
              <h3>Agile Development</h3>
              <p>We embrace an iterative, customer-centric approach to deliver high-quality software faster and adapt seamlessly to evolving requirements.</p>
            </div>
          </div> 
          
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box">
              <i class="bi bi-cloud-check"></i>
              <h3>Future-Ready Architecture</h3>
              <p>Designing scalable and secure solutions using modern cloud-native principles, ensuring your application lasts the test of time.</p>
            </div>
          </div> 
          
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box">
              <i class="bi bi-code-slash"></i>
              <h3>End-to-End Expertise</h3>
              <p>From concept and UI/UX design to deployment and maintenance, we cover the full development lifecycle under one roof.</p>
            </div>
          </div> 
          
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="icon-box">
              <i class="bi bi-graph-up"></i>
              <h3>Performance Driven Results</h3>
              <p>Focusing on measurable outcomes and high-performing, optimized code that directly contributes to your business success and ROI.</p>
            </div>
          </div> 
        </div>
      </div>
    </div>
  </div>
</section>
<section id="tech-stack" class="featured section">

    <div class="container section-title" data-aos="fade-up">
        <h2 class="display-6 fw-bold">Our Core Technology Stack & Competencies</h2>
        <p>We leverage cutting-edge frameworks and robust development practices to build scalable, high-performance solutions.</p>
    </div><div class="container">
        <div class="row gy-5 align-items-stretch" data-aos="fade-up" data-aos-delay="100">

            <div class="col-lg-4 col-md-6">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-file-earmark-code"></i>
                    </div>
                    <h3 class="title">Robust Backend Engineering (Laravel)</h3>
                    <p>Building secure, high-speed APIs and robust server-side logic for complex applications and SaaS platforms.</p>
                    <a href="{{ route('services.backend') }}" class="btn-tech mt-auto">View Backend Capabilities <i class="bi bi-arrow-right"></i></a>
                </div>
            </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-braces"></i>
                    </div>
                    <h3 class="title">Modern Frontend Architecture</h3>
                    <p>Creating highly interactive and responsive user interfaces with expertise in leading JavaScript frameworks (React, Vue).</p>
                    <a href="{{ route('services.frontend') }}" class="btn-tech mt-auto">Explore UI Frameworks <i class="bi bi-arrow-right"></i></a>
                </div>
            </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-app-indicator"></i>
                    </div>
                    <h3 class="title">Native & Cross-Platform Mobility</h3>
                    <p>Expert development for iOS and Android, delivering seamless performance and optimal user experience across all devices.</p>
                    <a href="{{ route('services.mobile') }}" class="btn-tech mt-auto">See Mobile Apps <i class="bi bi-arrow-right"></i></a>
                </div>
            </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-cloud-upload"></i>
                    </div>
                    <h3 class="title">Cloud Infrastructure & DevOps</h3>
                    <p>Automating deployment (CI/CD) and managing scalable, cost-effective cloud solutions on AWS, Azure, and Google Cloud.</p>
                    <a href="{{ route('services.devops') }}" class="btn-tech mt-auto">DevOps Solutions <i class="bi bi-arrow-right"></i></a>
                </div>
            </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-database"></i>
                    </div>
                    <h3 class="title">Database Architecture & Optimization</h3>
                    <p>Designing and optimizing relational and NoSQL databases (MySQL, MongoDB) for speed, integrity, and large-scale data handling.</p>
                    <a href="{{ route('services.database') }}" class="btn-tech mt-auto">Data Engineering <i class="bi bi-arrow-right"></i></a>
                </div>
            </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="tech-card-item">
                    <div class="icon-wrap">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3 class="title">Quality Assurance & Security Audits</h3>
                    <p>Implementing rigorous testing methodologies (Unit, Integration, Security) to ensure a flawless, bug-free, and secure product launch.</p>
                    <a href="{{ route('services.qa') }}" class="btn-tech mt-auto">QA Processes <i class="bi bi-arrow-right"></i></a>
                </div>
            </div></div>
    </div>

</section>
<section id="process" class="process-timeline section dark-background"> 

  <div class="container">
    
    <div class="container section-title" data-aos="fade-up">
        <h2>Our Agile Development Process</h2>
        <p>A structured, transparent journey from concept to market dominance.</p>
    </div>

    <!-- Timeline Wrapper -->
    <div class="timeline-wrapper position-relative">
        
        <!-- Connecting Line (Desktop) -->
        <div class="timeline-line d-none d-lg-block"></div>

        <div class="row gy-5">

            <!-- Step 1 -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="process-card text-center">
                    <div class="step-icon-wrapper">
                        <div class="step-number">01</div>
                        <i class="bi bi-lightbulb step-icon"></i>
                    </div>
                    <h4>Discovery & Strategy</h4>
                    <p>We deep-dive into your vision, analyzing market feasibility and technical requirements to map out a precise architectural blueprint.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="process-card text-center">
                     <div class="step-icon-wrapper">
                        <div class="step-number">02</div>
                        <i class="bi bi-cpu step-icon"></i>
                    </div>
                    <h4>Design & Development</h4> 
                    <p>Our experts craft intuitive UI/UX designs and write clean, scalable code in an iterative Agile environment, ensuring rapid progress.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="process-card text-center">
                     <div class="step-icon-wrapper">
                        <div class="step-number">03</div>
                        <i class="bi bi-rocket-takeoff step-icon"></i>
                    </div>
                    <h4>Deployment & Growth</h4> 
                    <p>We launch your product with a rigorous security check and provide ongoing DevOps support to scale effortlessly as your user base grows.</p>
                </div>
            </div>

        </div>

        <!-- Timeline Finisher Node -->
        <div class="timeline-finish-wrapper text-center mt-5" data-aos="zoom-in" data-aos-delay="400">
            <div class="timeline-finish-node">
                <i class="bi bi-trophy-fill finish-icon"></i>
                <span class="finish-text">Market Domination</span>
            </div>
        </div>

    </div>

  </div>

</section>
<section id="features" class="features section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Our Core Services in Detail</h2>
    <p>We deliver specialized, end-to-end development services to meet the unique technological demands of every business sector.</p>
  </div><div class="container">

    <div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
        <img src="assets/img/bizzauto.png" class="img-fluid" style="width: 100%; height: 250px;" alt="Enterprise Web Platform Mockup">
      </div>
      <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
        <h3>Building High-Performance Enterprise Web Solutions.</h3>
        <p class="fst-italic">
          We specialize in developing complex, custom web applications, SaaS platforms, and B2B portals using robust back-end technology.
        </p>
        <ul>
          <li><i class="bi bi-check"></i><span> Custom Laravel Development & API Integration.</span></li>
          <li><i class="bi bi-check"></i> <span>Scalable database architecture (MySQL, PostgreSQL).</span></li>
          <li><i class="bi bi-check"></i> <span>Advanced Security Protocols and Data Encryption.</span></li>
        </ul>
      </div>
    </div><div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
        <img src="assets/img/appdevelop.jpg" class="img-fluid" alt="Mobile App Development Ecosystem">
      </div>
      <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
        <h3>Mobile Application Excellence (Native & Hybrid).</h3>
        <p class="fst-italic">
          Delivering fast, responsive, and engaging mobile apps tailored for iOS and Android, focusing on seamless user experience (UI/UX).
        </p>
        <p>
          Native Development (Swift/Kotlin) for peak performance. Cross-Platform Solutions (React Native/Flutter). App Store and Google Play deployment management.
        </p>
      </div>
    </div><div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
        <img src="assets/img/ui ux.jpg" class="img-fluid" alt="UX Design Wireframe">
      </div>
      <div class="col-md-7" data-aos="fade-up">
        <h3>Strategic UI/UX Design and Product Prototyping.</h3>
        <p>Our design team focuses on intuitive user journeys and stunning interfaces that reduce friction and maximize client engagement and conversion rates.</p>
        <ul>
          <li><i class="bi bi-check"></i> <span>User Research, Wireframing, and Information Architecture.</span></li>
          <li><i class="bi bi-check"></i><span> High-Fidelity Prototyping (Figma/Sketch).</span></li>
          <li><i class="bi bi-check"></i> <span>Usability Testing and A/B Optimization.</span>.</li>
        </ul>
      </div>
    </div><div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out">
        <img src="assets/img/cloud.jpg" class="img-fluid" alt="Cloud and DevOps Automation">
      </div>
      <div class="col-md-7 order-2 order-md-1" data-aos="fade-up">
        <h3>Robust Cloud Deployment and DevOps Automation.</h3>
        <p class="fst-italic">
          Utilizing leading cloud providers (AWS, Azure) to ensure your application runs efficiently, securely, and at optimal cost with full automation.
        </p>
        <p>
          CI/CD Pipeline Setup (Continuous Integration/Deployment). Cloud Architecture and Resource Optimization. Managed Hosting, Monitoring, and 24/7 Support.
        </p>
      </div>
    </div></div>

</section>

    <!-- Portfolio Section ("Visionary Projects") -->
    <section id="portfolio" class="portfolio section dark-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Selected Works</h2>
        <p>Engineering digital dominance through scalable architecture and human-centric design.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="portfolio-grid">
            
            <!-- Hero Project (FinTech) -->
            <div class="project-item hero-item">
                <div class="project-bg" style="background-image: url('assets/img/futuristic fintech dashboard.jpg');"></div>
                <div class="project-content">
                    <span class="badge-tech">FinTech Core</span>
                    <h3>NeoBank Enterprise Platform</h3>
                    <p>Reinventing digital banking with a microservices-first architecture handling 5M+ Txn/sec.</p>
                    <a href="#" class="btn-case-study">View Case Study <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <!-- Secondary Project (AI/Health) -->
            <div class="project-item">
                <div class="project-bg" style="background-image: url('assets/img/medical interface HUD.jpg');"></div>
                <div class="project-content">
                    <span class="badge-tech">AI & Health</span>
                    <h3>MediSense AI Diagnostics</h3>
                    <p>Machine learning models for early pathology detection.</p>
                    <a href="#" class="btn-case-study link-only">Explore <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <!-- Secondary Project (Logistics) -->
            <div class="project-item">
                <div class="project-bg" style="background-image: url('assets/img/global supply chain map.jpg');"></div>
                <div class="project-content">
                    <span class="badge-tech">IoT Logistics</span>
                    <h3>GlobalChain Track</h3>
                    <p>Real-time supply chain visibility across 4 continents.</p>
                    <a href="#" class="btn-case-study link-only">Explore <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

             <!-- Wide Project (Retail) -->
             <div class="project-item wide-item">
                <div class="project-bg" style="background-image: url('assets/img/hero-img.png');"></div> <!-- Placeholder -->
                <div class="project-overlay"></div> <!-- Extra dimming -->
                <div class="project-content">
                    <span class="badge-tech">E-Commerce Scale</span>
                    <h3>RetailNext Omnichannel</h3>
                    <p>Unified cart experience bridging offline stores and digital marketplaces.</p>
                    <a href="#" class="btn-case-study">View Case Study <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

        </div>

      </div>

    </section><!-- /Portfolio Section -->

  <section id="testimonials" class="testimonials section light-background">

  <div class="container section-title" data-aos="fade-up">
    <h2>Testimonials</h2>
    <p>We work with great people! Read what our clients have to say about our professional service and dedication.</p>
  </div><div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          }
        }
      </script>
      
      <div class="swiper-wrapper">

        <div class="swiper-slide">
          <div class="testimonial-card shadow-effect">
            
            <div class="testimonial-header">
              <h3>Mubashir Muhammad</h3>
              <h4>Senior Full-Stack Developer</h4>
            </div>
            
            <div class="testimonial-body">
              <p class="quote-text">
                <i class="bi bi-quote quote-icon-left"></i>
                <span>"Invaluable mentor; his guidance drastically improved the productivity and technical maturity of the entire team."</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>

            <div class="testimonial-footer">
              <div class="rating-stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
            </div>
            
          </div>
        </div><div class="swiper-slide">
          <div class="testimonial-card shadow-effect">
            
            <div class="testimonial-header">
              <h3>Haya Shakil Chhotani</h3>
              <h4>Junior Full Stack Developer </h4>
            </div>
            
            <div class="testimonial-body">
              <p class="quote-text">
                <i class="bi bi-quote quote-icon-left"></i>
                <span>"Demonstrates an impressive commitment to testing and best practices , Always approaches new challenges with enthusiasm and keeps the team's motivation high through a positive outlook."</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
            
            <div class="testimonial-footer">
              <div class="rating-stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
              </div>
            </div>
            
          </div>
        </div><div class="swiper-slide">
          <div class="testimonial-card shadow-effect">
            
            <div class="testimonial-header">
              <h3>Naushad Hussain</h3>
              <h4>Senior Digital Marketer</h4>
            </div>
            
            <div class="testimonial-body">
              <p class="quote-text">
                <i class="bi bi-quote quote-icon-left"></i>
                <span>"Their strategy established our brand as dominant in the online market. Our company is now consistently visible at the forefront of search results."</span>
                <i class="bi bi-quote quote-icon-right"></i>
              </p>
            </div>
            
            <div class="testimonial-footer">
              <div class="rating-stars">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
            </div>
            
          </div>
        </div></div>
      <div class="swiper-pagination"></div>
    </div>

  </div>

</section>```


    
<button id="chat-toggle-button" style="background-color: #004272" onclick="toggleChat()">💬 Chat Here</button>

<div id="chat-window" class="hidden">
    <div class="chat-header">
        SoftDAP Support
        <button onclick="toggleChat()" style="float: right; background: none; border: none; color: white; font-size: 20px; cursor: pointer;">×</button>
    </div>
    <div class="chat-body">
        <p class="bot-message">Hello! How can we help you today?</p>
    </div>
    <div class="chat-input-container">
        <input type="text" id="user-input" placeholder="Type your message..." onkeypress="if(event.key==='Enter'){event.preventDefault();sendMessage();}">
        <button type="button" onclick="sendMessage()">Send</button>
    </div>
</div>
<!--   
    <section id="pricing" class="pricing section dark-background">

     
      <div class="container section-title" data-aos="fade-up">
        <h2>Pricing</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div>
      <div class="container" data-aos="zoom-in" data-aos-delay="100">

        <div class="row g-4">

          <div class="col-lg-4">
            <div class="pricing-item">
              <h3>Free Plan</h3>
              <div class="icon">
                <i class="bi bi-box"></i>
              </div>
              <h4><sup>$</sup>0<span> / month</span></h4>
              <ul>
                <li><i class="bi bi-check"></i> <span>Quam adipiscing vitae proin</span></li>
                <li><i class="bi bi-check"></i> <span>Nec feugiat nisl pretium</span></li>
                <li><i class="bi bi-check"></i> <span>Nulla at volutpat diam uteera</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Pharetra massa massa ultricies</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Massa ultricies mi quis hendrerit</span></li>
              </ul>
              <div class="text-center"><a href="#" class="buy-btn">Buy Now</a></div>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="pricing-item featured">
              <h3>Business Plan</h3>
              <div class="icon">
                <i class="bi bi-rocket"></i>
              </div>

              <h4><sup>$</sup>29<span> / month</span></h4>
              <ul>
                <li><i class="bi bi-check"></i> <span>Quam adipiscing vitae proin</span></li>
                <li><i class="bi bi-check"></i> <span>Nec feugiat nisl pretium</span></li>
                <li><i class="bi bi-check"></i> <span>Nulla at volutpat diam uteera</span></li>
                <li><i class="bi bi-check"></i> <span>Pharetra massa massa ultricies</span></li>
                <li><i class="bi bi-check"></i> <span>Massa ultricies mi quis hendrerit</span></li>
              </ul>
              <div class="text-center"><a href="#" class="buy-btn">Buy Now</a></div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="pricing-item">
              <h3>Developer Plan</h3>
              <div class="icon">
                <i class="bi bi-send"></i>
              </div>
              <h4><sup>$</sup>49<span> / month</span></h4>
              <ul>
                <li><i class="bi bi-check"></i> <span>Quam adipiscing vitae proin</span></li>
                <li><i class="bi bi-check"></i> <span>Nec feugiat nisl pretium</span></li>
                <li><i class="bi bi-check"></i> <span>Nulla at volutpat diam uteera</span></li>
                <li><i class="bi bi-check"></i> <span>Pharetra massa massa ultricies</span></li>
                <li><i class="bi bi-check"></i> <span>Massa ultricies mi quis hendrerit</span></li>
              </ul>
              <div class="text-center"><a href="#" class="buy-btn">Buy Now</a></div>
            </div>
          </div>

        </div>

      </div>

    </section> -->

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


<!--  
    <section id="contact" class="contact section dark-background">

     
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div>

      <div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>A108 Adam Street, New York, NY 535022</p>
              </div>
            </div>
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
                <p>info@example.com</p>
              </div>
            </div>
          </div>

          <div class="col-lg-8">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>

                  <button type="submit">Send Message</button>
                </div>

              </div>
            </form>
          </div>

        </div>

      </div>

    </section> -->

        </main>
         <script>
// Unique session ID generate karna (har user ke liye)
let sessionId = localStorage.getItem('chatbot_session_id');
if (!sessionId) {
    sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    localStorage.setItem('chatbot_session_id', sessionId);
}

// User info storage
let userData = {
    name: localStorage.getItem('chat_user_name'),
    email: localStorage.getItem('chat_user_email'),
    phone: localStorage.getItem('chat_user_phone')
};

function toggleChat() {
    const chatWindow = document.getElementById('chat-window');
    const chatToggleButton = document.getElementById('chat-toggle-button');
    
    chatWindow.classList.toggle('hidden');
    
    // Chat Here button ko hide/show karna
    if (!chatWindow.classList.contains('hidden')) {
        // Chat open hai - button hide karo
        chatToggleButton.style.display = 'none';
        
        // Zaroori Check: Agar user info (name ya email) nahi hai, to pehle wo collect karo
        if (!userData.name || !userData.email) {
            showUserInfoForm();
        } else {
            // Agar info saved hai, to seedha chat history load karo
            loadChatHistory();
        }
    } else {
        // Chat close hai - button show karo
        chatToggleButton.style.display = 'flex';
    }
}

// Chat close button ke liye bhi handler add karein
document.addEventListener('DOMContentLoaded', function() {
    const closeChatButton = document.querySelector('.chat-header button');
    
    if (closeChatButton) {
        closeChatButton.addEventListener('click', function() {
            const chatWindow = document.getElementById('chat-window');
            const chatToggleButton = document.getElementById('chat-toggle-button');
            
            chatWindow.classList.add('hidden');
            chatToggleButton.style.display = 'flex'; // Button wapas show karo
        });
    }
});

// USER INFO FORM DIKHANA
function showUserInfoForm() {
    const chatBody = document.querySelector('.chat-body');
    // Important: Purana content clear karein
    chatBody.innerHTML = `
        <div style="padding: 15px;">
            <p class="bot-message" style="margin-bottom: 20px;">Welcome! To help us serve you better, please share your details:</p>
            <div id="user-info-form" style="margin-top: 15px;">
                <input type="text" id="user-name" placeholder="Your Name" 
                       style="width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 5px; border: 1px solid #ddd;" required>
                <input type="email" id="user-email" placeholder="Your Email" 
                       style="width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 5px; border: 1px solid #ddd;" required>
                <input type="tel" id="user-phone" placeholder="Your Phone (Optional)" 
                       style="width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ddd;">
                <button type="button" onclick="submitUserInfo()" style="width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                    Start Chat
                </button>
            </div>
        </div>
    `;
    // Input/Send area ko hide kar dein jab form active ho
    document.querySelector('.chat-input-container').style.display = 'none';
}

function submitUserInfo() {
    const nameInput = document.getElementById('user-name');
    const emailInput = document.getElementById('user-email');
    const phoneInput = document.getElementById('user-phone');
    
    const name = nameInput ? nameInput.value.trim() : '';
    const email = emailInput ? emailInput.value.trim() : '';
    const phone = phoneInput ? phoneInput.value.trim() : '';
    
    if (!name || !email) {
        alert('Please enter your Name and Email. These fields are required.');
        nameInput.focus();
        return;
    }
    
    userData.name = name;
    userData.email = email;
    userData.phone = phone;
    
    // Local storage mein save karo
    localStorage.setItem('chat_user_name', userData.name);
    localStorage.setItem('chat_user_email', userData.email);
    localStorage.setItem('chat_user_phone', userData.phone);
    
    // Chat start karo aur input area wapis dikhao
    document.querySelector('.chat-input-container').style.display = 'flex'; // Display wapis on karo
    loadChatHistory();
}

async function sendMessage(event) {
    // Agar user data nahi hai, toh message na bhejo
    if (!userData.name || !userData.email) {
        showUserInfoForm(); // Form dobara dikhao
        alert('Please submit your details first to start the chat.');
        return;
    }

    // Prevent any form submission
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    // ... (baki code same hai, sirf upar ki check add ki hai) ...
    const input = document.getElementById('user-input');
    const message = input.value.trim();
    if (message === "") return;

    const chatBody = document.querySelector('.chat-body');

    // User ka message display karna
    chatBody.innerHTML += `<p class="user-message">${escapeHtml(message)}</p>`;
    input.value = '';
    chatBody.scrollTop = chatBody.scrollHeight;

    // Loading indicator
    const loadingId = 'loading_' + Date.now();
    chatBody.innerHTML += `<p class="bot-message" id="${loadingId}">Typing...</p>`;
    chatBody.scrollTop = chatBody.scrollHeight;

    try {
        
        // Laravel backend ko request bhejni WITH USER DATA
        const response = await fetch('/api/chatbot/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                message: message,
                session_id: sessionId,
                user_name: userData.name,
                user_email: userData.email,
                user_phone: userData.phone
            })
        });

        const data = await response.json();

        // Loading message remove karna
        document.getElementById(loadingId)?.remove();

        if (data.success) {
            // Bot ka response display karna
            chatBody.innerHTML += `<p class="bot-message">${data.reply}</p>`;
        } else {
            // Server 500 ya validation error aane par
            chatBody.innerHTML += `<p class="bot-message">Sorry, something went wrong. Please try again. (Server Error)</p>`;
        }

    } catch (error) {
        document.getElementById(loadingId)?.remove();
        chatBody.innerHTML += `<p class="bot-message">Connection error. Please check your internet and try again.</p>`;
    }

    chatBody.scrollTop = chatBody.scrollHeight;
    
    return false;
}

// ... (loadChatHistory, escapeHtml, and DOMContentLoaded listeners are the same) ...

async function loadChatHistory() {
    const chatBody = document.querySelector('.chat-body');
    // Input/Send area ko wapis show karo
    document.querySelector('.chat-input-container').style.display = 'flex'; 

    // Chat history load karne se pehle chat body ko clean karo
    chatBody.innerHTML = `<p class="bot-message">Hello ${userData.name || 'there'}! How can we help you today?</p>`;
    
    try {
        const response = await fetch(`/api/chatbot/history?session_id=${sessionId}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success && data.history && data.history.length > 0) {
            data.history.forEach(msg => {
                chatBody.innerHTML += `<p class="user-message">${escapeHtml(msg.user_message)}</p>`;
                chatBody.innerHTML += `<p class="bot-message">${msg.bot_response}</p>`;
            });

            chatBody.scrollTop = chatBody.scrollHeight;
        }
    } catch (error) {
        console.error('Error loading history:', error);
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('user-input');
    if (input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault(); 
                sendMessage(e);
            }
        });
    }
});

// Initial check: Jab page load ho to input container ko hide rakho agar user info nahi hai
if (!userData.name || !userData.email) {
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.chat-input-container').style.display = 'none';
    });
}

</script>

@endsection