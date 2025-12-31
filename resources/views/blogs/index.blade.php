@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/blog-dark.css') }}">

<main class="main">
    <div class="about-hero dark-background" style="background-image: url('{{ asset('assets/img/page-title-bg.jpg') }}');">
        <div class="container" data-aos="fade-up">
            <h1 class="display-3 fw-bold">📖 Insights & Stories</h1>
            <p class="lead mx-auto">Exploring innovation, technology, and digital transformation</p>
            
            <nav class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li class="current">Blog</li>
                </ul>
            </nav>
        </div>
    </div>



    @if($featuredBlog && !request('search'))
    <section class="featured-blog-section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="featured-blog">
                <div class="row g-0">
                    <div class="col-lg-6">
                        <div class="featured-blog-image">
                            <span class="featured-badge">
                                <i class="bi bi-star-fill"></i> Featured Post
                            </span>
                            @if($featuredBlog->featured_image)
                            <img src="{{ asset($featuredBlog->featured_image) }}" alt="{{ $featuredBlog->title }}">
                            @else
                            <img src="https://via.placeholder.com/800x600/1e293b/559bcc?text=Featured+Blog" alt="{{ $featuredBlog->title }}">
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="featured-blog-content">
                            <h2 class="featured-title">
                                <a href="{{ route('blogs.show', $featuredBlog->slug) }}">{{ $featuredBlog->title }}</a>
                            </h2>
                            <div class="featured-meta">
                                <span><i class="bi bi-calendar-event"></i> {{ $featuredBlog->formatted_date }}</span>
                                <span><i class="bi bi-person-circle"></i> {{ $featuredBlog->author }}</span>
                                <span><i class="bi bi-clock-history"></i> {{ $featuredBlog->reading_time }} min read</span>
                            </div>
                            <p class="featured-excerpt">{{ Str::limit($featuredBlog->excerpt, 200) }}</p>
                            <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="btn-read-featured">
                                Read Full Article <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    
    <section class="blog-grid-section">
        <div class="container">
            <div class="section-title-blog" data-aos="fade-up">
                <h2>{{ request('search') ? 'Search Results' : 'Latest Articles' }}</h2>
                <p>Stay updated with our latest insights and industry trends</p>
            </div>
                <section class="search-section py-4">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <form action="{{ route('blogs.index') }}" method="GET" class="search-form">
                        <div class="input-group shadow-sm border rounded-pill overflow-hidden bg-white">
                            <span class="input-group-text bg-white border-0 ps-4">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-0 py-3" placeholder="Search blogs..." value="{{ request('search') }}">
                            <button class="btn btn-primary px-4 fw-bold" type="submit" style="background-color: var(--accent-color); border: none;">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

            @if($blogs->count() > 0)
            <div class="row g-4">
                @foreach($blogs as $blog)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="blog-card">
                        <div class="blog-card-image">
                            @if($blog->featured_image)
                            <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}">
                            @else
                            <img src="https://via.placeholder.com/600x400/1e293b/559bcc?text=Blog+Post" alt="{{ $blog->title }}">
                            @endif
                        </div>
                        
                        <div class="blog-card-body">
                        <div class="blog-meta">
    <span>
        <i class="bi bi-calendar-event"></i> 
        {{ $blog->created_at->format('M d, Y') }}
    </span>
<span>
    <i class="bi bi-book"></i> <!-- Ya bi-eye -->
    {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} min read
</span>
</div>
                            
                            <h3 class="blog-title">
                                <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                            </h3>
                            
                            <p class="blog-excerpt">{{ Str::limit($blog->excerpt, 120) }}</p>
                            
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="read-more-btn">
                                Read More <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="blog-pagination d-flex justify-content-center mt-5">
                {{ $blogs->appends(request()->input())->links() }}
            </div>
            @else
            <div class="no-blogs text-center py-5">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="mt-3">No articles found</h3>
                <p>Try searching with different keywords or browse our categories.</p>
                <a href="{{ route('blogs.index') }}" class="btn btn-outline-primary mt-3">View All Blogs</a>
            </div>
            @endif
        </div>
    </section>

    <section class="blog-cta-section py-5 mb-5 mt-4">
        <div class="container">
            <div class="p-5 text-center bg-dark text-white rounded-4 shadow" style="background: linear-gradient(135deg, #1e293b 0%, #2d465e 100%);">
                <h2 class="fw-bold mb-3">Need a website or software?</h2>
                <p class="lead mb-4 opacity-75">Our expert team is ready to turn your ideas into digital reality.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold rounded-pill" style="background-color: var(--accent-color); border: none;">
                    Get Free Consultation <i class="bi bi-chat-right-text ms-2"></i>
                </a>
            </div>
        </div>
    </section>

</main>

@endsection