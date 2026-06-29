<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    use HasFactory;

    protected $table = 'blog_categories';

    protected $fillable = [
        'name',
        'slug',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    // 🔗 Relations
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }

    public function publishedBlogs()
    {
        return $this->hasMany(Blog::class, 'category_id')
            ->where('status', 'published');
    }

    // 🔎 Scope
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}