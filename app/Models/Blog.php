<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    // Table name (optional, Laravel auto-detects 'blogs')
    protected $table = 'blogs';

    // Mass assignable fields
   protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'author',
        'is_published',
        'views'
    ];


    // Cast attributes to specific types
    protected $casts = [
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Boot method - Auto generate slug from title
     */
    public static function boot()
    {
        parent::boot();
        
        // When creating new blog
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title);
            }
        });

        // When updating blog
        static::updating(function ($blog) {
            if ($blog->isDirty('title')) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }

    /**
     * Scope: Get only published blogs
     * Usage: Blog::published()->get()
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope: Get latest blogs first
     * Usage: Blog::latest()->get()
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Increment view count
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get formatted date (e.g., "Dec 18, 2024")
     * Usage: $blog->formatted_date
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y');
    }

    /**
     * Calculate reading time in minutes
     * Usage: $blog->reading_time
     */
    public function getReadingTimeAttribute()
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / 200); // Average reading speed: 200 words/min
        return $minutes;
    }

    /**
     * Get short excerpt (first 150 characters)
     * Usage: $blog->short_excerpt
     */
    public function getShortExcerptAttribute()
    {
        return Str::limit($this->excerpt, 150);
    }

    /**
     * Check if blog is published
     * Usage: $blog->is_live
     */
    public function getIsLiveAttribute()
    {
        return $this->is_published;
    }
}