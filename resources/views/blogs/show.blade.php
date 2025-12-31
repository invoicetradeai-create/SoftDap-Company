@extends('layouts.app')

@section('content')

<style>
    /* Blog Detail Hero Section */
    .blog-detail-hero {
        background: linear-gradient(135deg, #0b1120 0%, #1e293b 100%);
        padding: 150px 0 80px;
        margin-top: 0;
        position: relative;
        overflow: hidden;
    }

    .blog-detail-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(85, 155, 204, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(85, 155, 204, 0.1) 0%, transparent 50%);
    }

    .blog-detail-hero .container {
        position: relative;
        z-index: 2;
    }

    .back-to-blogs {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 30px;
        padding: 10px 20px;
        border-radius: 30px;
        background: rgba(85, 155, 204, 0.1);
        border: 1px solid rgba(85, 155, 204, 0.2);
        transition: all 0.3s ease;
        font-family: var(--heading-font);
    }

    .back-to-blogs:hover {
        color: #fff;
        background: rgba(85, 155, 204, 0.2);
        border-color: rgba(85, 155, 204, 0.4);
        transform: translateX(-5px);
    }

    .blog-detail-title {
        font-family: var(--heading-font);
        font-size: 3.5rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 25px;
        line-height: 1.2;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        animation: fadeInUp 0.8s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .blog-detail-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.8);
        animation: fadeInUp 0.8s ease 0.2s backwards;
    }

    .blog-detail-meta span {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: rgba(85, 155, 204, 0.15);
        border-radius: 25px;
        border: 1px solid rgba(85, 155, 204, 0.2);
    }

    .blog-detail-meta i {
        color: #559bcc;
        font-size: 1.1rem;
    }

    /* Featured Image Section */
    .featured-image-section {
        padding: 60px 0;
        background: #0b1120;
    }

    .blog-featured-image {
        width: 100%;
        max-height: 550px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5),
                    0 0 0 1px rgba(85, 155, 204, 0.1);
        transition: all 0.4s ease;
        animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .blog-featured-image:hover {
        transform: translateY(-5px);
        box-shadow: 0 40px 100px rgba(85, 155, 204, 0.2),
                    0 0 0 1px rgba(85, 155, 204, 0.2);
    }

    /* Blog Content Section */
    .blog-content-section {
        padding: 80px 0;
        background: linear-gradient(180deg, #0b1120 0%, #1e293b 100%);
    }

    .blog-content-wrapper {
        max-width: 900px;
        margin: 0 auto;
    }

    .blog-content {
        font-size: 1.15rem;
        line-height: 1.9;
        color: rgba(255, 255, 255, 0.9);
        background: rgba(30, 41, 59, 0.5);
        padding: 50px;
        border-radius: 20px;
        border: 1px solid rgba(85, 155, 204, 0.1);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .blog-content h2,
    .blog-content h3,
    .blog-content h4 {
        font-family: var(--heading-font);
        margin-top: 2.5rem;
        margin-bottom: 1.5rem;
        color: #ffffff;
        font-weight: 700;
    }

    .blog-content h2 {
        font-size: 2.2rem;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(85, 155, 204, 0.3);
    }

    .blog-content h3 {
        font-size: 1.7rem;
        color: #559bcc;
    }

    .blog-content h4 {
        font-size: 1.4rem;
    }

    .blog-content p {
        margin-bottom: 1.8rem;
        text-align: justify;
    }

    .blog-content strong {
        color: #ffffff;
        font-weight: 600;
    }

    .blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 2.5rem 0;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(85, 155, 204, 0.2);
    }

    .blog-content ul,
    .blog-content ol {
        margin: 2rem 0;
        padding-left: 2rem;
    }

    .blog-content li {
        margin-bottom: 1rem;
        color: rgba(255, 255, 255, 0.85);
        position: relative;
        padding-left: 10px;
    }

    .blog-content ul li::before {
        content: '▸';
        color: #559bcc;
        font-weight: bold;
        position: absolute;
        left: -15px;
    }

    .blog-content blockquote {
        border-left: 4px solid #559bcc;
        padding: 20px 25px;
        margin: 2.5rem 0;
        background: rgba(85, 155, 204, 0.1);
        border-radius: 8px;
        font-style: italic;
        color: rgba(255, 255, 255, 0.9);
        position: relative;
    }

    .blog-content blockquote::before {
        content: '"';
        font-size: 4rem;
        color: rgba(85, 155, 204, 0.3);
        position: absolute;
        top: -10px;
        left: 15px;
        font-family: Georgia, serif;
    }

    .blog-content code {
        background: rgba(85, 155, 204, 0.15);
        color: #559bcc;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 0.9em;
        font-family: 'Courier New', monospace;
        border: 1px solid rgba(85, 155, 204, 0.2);
    }

    .blog-content pre {
        background: rgba(11, 17, 32, 0.8);
        padding: 25px;
        border-radius: 12px;
        overflow-x: auto;
        margin: 2.5rem 0;
        border: 1px solid rgba(85, 155, 204, 0.2);
        box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .blog-content pre code {
        background: none;
        color: #559bcc;
        padding: 0;
        border: none;
    }

    /* Share Section */
    .share-section {
        margin: 60px 0 0;
        padding: 40px;
        background: linear-gradient(135deg, rgba(85, 155, 204, 0.1) 0%, rgba(85, 155, 204, 0.05) 100%);
        border-radius: 20px;
        text-align: center;
        border: 1px solid rgba(85, 155, 204, 0.2);
        backdrop-filter: blur(10px);
    }

    .share-section h4 {
        font-family: var(--heading-font);
        font-size: 1.5rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .share-section h4 i {
        color: #559bcc;
    }

    .share-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .share-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        color: white;
        font-size: 1.3rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .share-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.1);
        transform: scale(0);
        transition: transform 0.4s;
        border-radius: 50%;
    }

    .share-btn:hover::before {
        transform: scale(1);
    }

    .share-btn:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
    }

    .share-btn.facebook { 
        background: linear-gradient(135deg, #3b5998, #2d4373);
        box-shadow: 0 5px 15px rgba(59, 89, 152, 0.4);
    }
    
    .share-btn.twitter { 
        background: linear-gradient(135deg, #1da1f2, #0c85d0);
        box-shadow: 0 5px 15px rgba(29, 161, 242, 0.4);
    }
    
    .share-btn.linkedin { 
        background: linear-gradient(135deg, #0077b5, #005885);
        box-shadow: 0 5px 15px rgba(0, 119, 181, 0.4);
    }
    
    .share-btn.whatsapp { 
        background: linear-gradient(135deg, #25d366, #1da851);
        box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
    }

    /* Related Blogs Section */
    .related-blogs {
        padding: 80px 0;
        background: #0b1120;
        position: relative;
    }

    .related-blogs::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(85, 155, 204, 0.3), transparent);
    }

    .related-blogs-title {
        font-family: var(--heading-font);
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 60px;
        color: #ffffff;
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .related-blogs-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, #559bcc, #4a90e2);
        border-radius: 2px;
    }

    .related-blog-card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(30, 41, 59, 0.6) 100%);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(85, 155, 204, 0.2);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .related-blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(85, 155, 204, 0.2);
        border-color: rgba(85, 155, 204, 0.4);
    }

    .related-blog-img-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: linear-gradient(135deg, #559bcc 0%, #4a90e2 100%);
    }

    .related-blog-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .related-blog-card:hover .related-blog-img {
        transform: scale(1.1) rotate(2deg);
    }

    .related-blog-img-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(11, 17, 32, 0.8) 100%);
        opacity: 0;
        transition: opacity 0.4s;
    }

    .related-blog-card:hover .related-blog-img-wrapper::after {
        opacity: 1;
    }

    .related-blog-body {
        padding: 25px;
    }

    .related-blog-title {
        font-family: var(--heading-font);
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 12px;
        line-height: 1.4;
    }

    .related-blog-title a {
        color: #ffffff;
        text-decoration: none;
        transition: color 0.3s;
        display: inline;
        background: linear-gradient(90deg, #559bcc, #4a90e2);
        background-size: 0% 2px;
        background-repeat: no-repeat;
        background-position: left bottom;
        padding-bottom: 2px;
        transition: background-size 0.3s ease, color 0.3s ease;
    }

    .related-blog-title a:hover {
        color: #559bcc;
        background-size: 100% 2px;
    }

    .related-blog-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .related-blog-meta i {
        color: #559bcc;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .blog-detail-hero {
            padding: 120px 0 60px;
        }

        .blog-detail-title {
            font-size: 2.5rem;
        }

        .blog-detail-meta {
            gap: 15px;
            font-size: 0.9rem;
        }

        .blog-detail-meta span {
            padding: 6px 12px;
        }

        .blog-featured-image {
            max-height: 350px;
        }

        .blog-content {
            padding: 30px 25px;
            font-size: 1.05rem;
        }

        .blog-content h2 {
            font-size: 1.8rem;
        }

        .blog-content h3 {
            font-size: 1.5rem;
        }

        .share-section {
            padding: 30px 20px;
        }

        .share-section h4 {
            font-size: 1.3rem;
        }

        .share-btn {
            width: 45px;
            height: 45px;
            font-size: 1.1rem;
        }

        .related-blogs {
            padding: 60px 0;
        }

        .related-blogs-title {
            font-size: 2rem;
            margin-bottom: 40px;
        }

        .related-blog-img-wrapper {
            height: 180px;
        }
    }

    @media (max-width: 480px) {
        .blog-detail-title {
            font-size: 2rem;
        }

        .blog-detail-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .blog-content {
            padding: 25px 20px;
        }

        .share-buttons {
            gap: 10px;
        }

        .related-blogs-title {
            font-size: 1.75rem;
        }
    }
</style>

<main class="main">
    <!-- Hero Section -->
    <section class="blog-detail-hero">
        <div class="container" data-aos="fade-up">
            <a href="{{ route('blogs.index') }}" class="back-to-blogs">
                <i class="bi bi-arrow-left-circle"></i> Back to Blogs
            </a>
            <h1 class="blog-detail-title">{{ $blog->title }}</h1>
            <div class="blog-detail-meta">
                <span><i class="bi bi-calendar-event"></i> {{ $blog->formatted_date }}</span>
                <span><i class="bi bi-person-circle"></i> {{ $blog->author }}</span>
                <span><i class="bi bi-clock-history"></i> {{ $blog->reading_time }} min read</span>
                <span><i class="bi bi-eye"></i> {{ $blog->views }} views</span>
            </div>
        </div>
    </section>

    <!-- Featured Image -->
    @if($blog->featured_image)
    <section class="featured-image-section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}" class="blog-featured-image">
        </div>
    </section>
    @endif

    <!-- Blog Content -->
    <section class="blog-content-section">
        <div class="container">
            <div class="blog-content-wrapper">
                <div class="blog-content" data-aos="fade-up" data-aos-delay="200">
                    {!! nl2br(e($blog->content)) !!}

                    <!-- Share Section -->
                    <div class="share-section">
                        <h4><i class="bi bi-share"></i> Share this article</h4>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn facebook" title="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($blog->title) }}" target="_blank" class="share-btn twitter" title="Share on Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->url()) }}&title={{ urlencode($blog->title) }}" target="_blank" class="share-btn linkedin" title="Share on LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($blog->title . ' ' . request()->url()) }}" target="_blank" class="share-btn whatsapp" title="Share on WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Blogs -->
    @if($relatedBlogs->count() > 0)
    <section class="related-blogs">
        <div class="container">
            <h3 class="related-blogs-title" data-aos="fade-up">Related Articles</h3>
            <div class="row g-4">
                @foreach($relatedBlogs as $relatedBlog)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="related-blog-card">
                        <div class="related-blog-img-wrapper">
                            @if($relatedBlog->featured_image)
                            <img src="{{ asset($relatedBlog->featured_image) }}" alt="{{ $relatedBlog->title }}" class="related-blog-img">
                            @else
                            <img src="https://via.placeholder.com/600x400/1e293b/559bcc?text=Blog+Post" alt="{{ $relatedBlog->title }}" class="related-blog-img">
                            @endif
                        </div>
                        
                        <div class="related-blog-body">
                            <h4 class="related-blog-title">
                                <a href="{{ route('blogs.show', $relatedBlog->slug) }}">{{ $relatedBlog->title }}</a>
                            </h4>
                            <p class="related-blog-meta">
                                <i class="bi bi-calendar-event"></i> {{ $relatedBlog->formatted_date }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</main>

@endsection