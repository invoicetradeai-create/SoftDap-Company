@extends('layouts.admin')

@section('title', 'Create New Blog')
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">


@section('content')
    <div class="blog-management-container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h2 class="page-title">➕ Create New Blog</h2>
                <p class="page-subtitle">Fill in the details below to create a new blog post</p>
            </div>
            <a href="{{ route('admin.blogs.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Back to Blogs
            </a>
        </div>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="bi bi-file-earmark-text"></i> Blog Details
                </h4>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="form-group">
                        <label for="title" class="form-label">
                            Blog Title <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Enter blog title" required maxlength="255">
                        <div class="char-count">
                            <span id="titleCount">0</span>/255 characters
                        </div>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Excerpt -->
                    <div class="form-group">
                        <label for="excerpt" class="form-label">
                            Excerpt/Summary <span class="required">*</span>
                        </label>
                        <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                  id="excerpt" name="excerpt" rows="3" 
                                  placeholder="Brief summary of the blog (shown in listings)" 
                                  required maxlength="500">{{ old('excerpt') }}</textarea>
                        <div class="char-count">
                            <span id="excerptCount">0</span>/500 characters
                        </div>
                        @error('excerpt')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Content -->
                    <div class="form-group">
                        <label for="content" class="form-label">
                            Blog Content <span class="required">*</span>
                        </label>
                        <textarea class="form-control content-editor @error('content') is-invalid @enderror" 
                                  id="content" name="content" 
                                  placeholder="Write your blog content here..." required>{{ old('content') }}</textarea>
                        @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Featured Image -->
                    <div class="form-group">
                        <label for="featured_image" class="form-label">
                            Featured Image
                        </label>
                        <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                               id="featured_image" name="featured_image" accept="image/*" 
                               onchange="previewImage(event)">
                        <small class="form-text">Recommended size: 1200x600px (JPG, PNG, GIF, max 2MB)</small>
                        @error('featured_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <img id="imagePreview" class="image-preview" alt="Image preview">
                    </div>

                    <!-- Author -->
                    <div class="form-group">
                        <label for="author" class="form-label">Author Name</label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror" 
                               id="author" name="author" value="{{ old('author', 'Admin') }}" 
                               placeholder="Author name">
                        @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Published Status -->
                    <div class="form-group">
                        <div class="form-check-custom">
                            <input class="form-check-input" type="checkbox" id="is_published" 
                                   name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                <strong>Publish immediately</strong>
                                <small>If unchecked, blog will be saved as draft</small>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-circle"></i> Create Blog
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn-cancel">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .blog-management-container {
            padding: 20px;
            max-width: 1200px;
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

        .btn-back {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
            color: white;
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

        .card-body {
            padding: 30px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
            display: block;
            font-size: 14px;
        }

        .required {
            color: #ef4444;
            margin-left: 3px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control:focus {
            outline: none;
            border-color: #559bcc;
            box-shadow: 0 0 0 3px rgba(85, 155, 204, 0.1);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            color: #ef4444;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        textarea.content-editor {
            min-height: 300px;
            font-family: 'Courier New', monospace;
        }

        .char-count {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            text-align: right;
        }

        .form-text {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }

        /* Image Preview */
        .image-preview {
            margin-top: 15px;
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            display: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Custom Checkbox */
        .form-check-custom {
            background: #f8f9fa;
            padding: 16px 20px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-check-custom:hover {
            border-color: #559bcc;
            background: #f0f4f8;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            margin-right: 12px;
            cursor: pointer;
            border: 2px solid #559bcc;
        }

        .form-check-input:checked {
            background-color: #559bcc;
            border-color: #559bcc;
        }

        .form-check-label {
            cursor: pointer;
            display: inline-block;
        }

        .form-check-label strong {
            display: block;
            color: #2c3e50;
            margin-bottom: 4px;
        }

        .form-check-label small {
            color: #666;
            font-size: 13px;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .btn-submit {
            background: linear-gradient(135deg, #2d465e 0%, #559bcc 100%);
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(85, 155, 204, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(85, 155, 204, 0.4);
        }

        .btn-cancel {
            background: #f8f9fa;
            color: #495057;
            padding: 14px 32px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            border-color: #ced4da;
            color: #495057;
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

            .btn-back {
                width: 100%;
                justify-content: center;
            }

            .card-body {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-submit, .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }

        @media screen and (max-width: 480px) {
            .page-title {
                font-size: 22px;
            }

            .card-body {
                padding: 15px;
            }
        }
    </style>

    <script>
        // Character counters
        document.getElementById('title').addEventListener('input', function() {
            document.getElementById('titleCount').textContent = this.value.length;
        });

        document.getElementById('excerpt').addEventListener('input', function() {
            document.getElementById('excerptCount').textContent = this.value.length;
        });

        // Image preview
        function previewImage(event) {
            const preview = document.getElementById('imagePreview');
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }

        // Set initial counts
        window.onload = function() {
            const titleInput = document.getElementById('title');
            const excerptInput = document.getElementById('excerpt');
            
            if (titleInput.value) {
                document.getElementById('titleCount').textContent = titleInput.value.length;
            }
            if (excerptInput.value) {
                document.getElementById('excerptCount').textContent = excerptInput.value.length;
            }
        }
    </script>
@endsection