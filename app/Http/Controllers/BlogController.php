<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of published blogs
     * URL: /blogs
     */
    public function index()
    {
        // Get all published blogs with pagination (9 per page)
        $blogs = Blog::where('is_published', true)
                    ->orderBy('created_at', 'desc')
                    ->paginate(9);
        
        // Get the latest published blog for featured section
        $featuredBlog = Blog::where('is_published', true)
                           ->orderBy('created_at', 'desc')
                           ->first();
        
        // Return view with data
        return view('blogs.index', compact('blogs', 'featuredBlog'));
    }

    /**
     * Display a single blog by slug
     * URL: /blogs/{slug}
     */
    public function show($slug)
    {
        // Find blog by slug and ensure it's published
        $blog = Blog::where('slug', $slug)
                   ->where('is_published', true)
                   ->firstOrFail(); // 404 if not found
        
        // Increment view count
        $blog->increment('views');
        
        // Get 3 related blogs (excluding current blog)
        $relatedBlogs = Blog::where('is_published', true)
                           ->where('id', '!=', $blog->id)
                           ->orderBy('created_at', 'desc')
                           ->take(3)
                           ->get();
        
        // Return single blog view
        return view('blogs.show', compact('blog', 'relatedBlogs'));
    }
}