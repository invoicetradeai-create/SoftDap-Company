@extends('layouts.admin')

@section('title', 'Manage Blogs')
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


@section('content')
    <div class="blog-management-container">
        <div class="page-header">
            <div>
                <h2 class="page-title">📝 Blog Management</h2>
                <p class="page-subtitle">Create, edit, and manage your blog posts</p>
            </div>
            <a href="{{ route('admin.blogs.create') }}" class="btn-create">
                <i class="bi bi-plus-circle"></i> Create New Blog
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.style.display='none'" class="alert-close">×</button>
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $blogs->total() }}</h3>
                    <p>Total Blogs</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 100%);">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $blogs->where('is_published', true)->count() }}</h3>
                    <p>Published</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);">
                    <i class="bi bi-file-earmark"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $blogs->where('is_published', false)->count() }}</h3>
                    <p>Drafts</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="bi bi-eye"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $blogs->sum('views') }}</h3>
                    <p>Total Views</p>
                </div>
            </div>
        </div>

        <!-- Blogs Table Card -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-list-ul"></i> All Blog Posts
                </h4>
            </div>

            <div class="table-responsive">
                @if($blogs->count() > 0)
                <table class="blogs-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <td data-label="Image">
                                @if($blog->featured_image)
                                <img src="{{ asset($blog->featured_image) }}" alt="{{ $blog->title }}" class="blog-thumbnail">
                                @else
                                <div class="blog-thumbnail-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                                @endif
                            </td>
                            <td data-label="Title">
                                <strong class="blog-title-text">{{ Str::limit($blog->title, 50) }}</strong>
                            </td>
                            <td data-label="Author">
                                <span class="author-badge">
                                    <i class="bi bi-person-circle"></i> {{ $blog->author }}
                                </span>
                            </td>
                            <td data-label="Status">
                                <form action="{{ route('admin.blogs.toggle-publish', $blog->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="status-badge {{ $blog->is_published ? 'status-published' : 'status-draft' }}">
                                        <i class="bi {{ $blog->is_published ? 'bi-check-circle' : 'bi-clock' }}"></i>
                                        {{ $blog->is_published ? 'Published' : 'Draft' }}
                                    </button>
                                </form>
                            </td>
                            <td data-label="Views">
                                <span class="views-badge">
                                    <i class="bi bi-eye"></i> {{ $blog->views }}
                                </span>
                            </td>
                            <td data-label="Date">
                                <span class="date-text">{{ $blog->created_at->format('M d, Y') }}</span>
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <a href="{{ route('blogs.show', $blog->slug) }}" class="btn-action btn-view" target="_blank" title="View Blog">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn-action btn-edit" title="Edit Blog">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete Blog">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $blogs->links() }}
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-message">
                        <span class="empty-icon">📝</span>
                        <h3>No blogs yet</h3>
                        <p>Start creating your first blog post!</p>
                        <a href="{{ route('admin.blogs.create') }}" class="btn-create" style="margin-top: 20px;">
                            <i class="bi bi-plus-circle"></i> Create Your First Blog
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .blog-management-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 28px;
            color: #2c3e50;
            font-weight: 700;
        }

        .page-subtitle {
            margin: 5px 0 0;
            color: #666;
            font-size: 14px;
        }

        .btn-create {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(85, 155, 204, 0.3);
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(85, 155, 204, 0.4);
            color: white;
        }

        /* Alert Styles */
        .alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success i {
            font-size: 20px;
        }

        .alert-close {
            margin-left: auto;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.3s;
        }

        .alert-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .stat-content h3 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            color: #2c3e50;
        }

        .stat-content p {
            margin: 5px 0 0;
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        /* Card Styles */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
            padding: 20px 24px;
        }

        .card-title {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .blogs-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        .blogs-table thead {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
        }

        .blogs-table th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .blogs-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: background-color 0.2s ease;
        }

        .blogs-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .blogs-table tbody tr:last-child {
            border-bottom: none;
        }

        .blogs-table td {
            padding: 16px;
            color: #495057;
            font-size: 14px;
            vertical-align: middle;
        }

        .blog-thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .blog-thumbnail-placeholder {
            width: 80px;
            height: 60px;
            background: linear-gradient(135deg, #e0e0e0, #f5f5f5);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 24px;
        }

        .blog-title-text {
            color: #2c3e50;
            font-weight: 600;
        }

        .author-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0f4f8;
            padding: 6px 12px;
            border-radius: 20px;
            color: #2d465e;
            font-size: 13px;
            font-weight: 500;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-published {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .status-published:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .status-draft {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .status-draft:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .views-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #667eea;
            font-weight: 600;
        }

        .date-text {
            color: #666;
            font-size: 13px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-view {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            color: white;
        }

        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
        }

        .btn-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-message {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .empty-icon {
            font-size: 64px;
        }

        .empty-message h3 {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .empty-message p {
            color: #666;
            font-size: 16px;
            margin: 0;
        }

        /* Pagination */
        .pagination-wrapper {
            padding: 20px 24px;
            display: flex;
            justify-content: center;
        }

        /* Mobile Responsive */
        @media screen and (max-width: 768px) {
            .blog-management-container {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                font-size: 24px;
            }

            .btn-create {
                width: 100%;
                justify-content: center;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-responsive {
                overflow-x: visible;
            }

            .blogs-table {
                min-width: 100%;
                border: 0;
            }

            .blogs-table thead {
                display: none;
            }

            .blogs-table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #e9ecef;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .blogs-table tbody tr:hover {
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .blogs-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 16px;
                border-bottom: 1px solid #f1f3f5;
                text-align: right;
            }

            .blogs-table td:last-child {
                border-bottom: none;
            }

            .blogs-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #2d465e;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 0.5px;
                flex-shrink: 0;
            }

            .blogs-table td:first-child {
                background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
                color: white;
                justify-content: center;
                padding: 16px;
            }

            .blogs-table td:first-child::before {
                display: none;
            }

            .action-buttons {
                justify-content: flex-end;
            }

            .empty-state {
                padding: 60px 20px;
            }

            .empty-icon {
                font-size: 48px;
            }

            .empty-message h3 {
                font-size: 20px;
            }
        }

        @media screen and (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .stat-content h3 {
                font-size: 28px;
            }

            .btn-create {
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
@endsection