<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model
{
    use HasFactory, HasSlug, UseHashids {
        UseHashids::resolveRouteBinding insteadof HasSlug;
    }

    protected $fillable = [
        'title', 'slug', 'tagline', 'season', 'problem_statement',
        'features', 'tech_stack', 'status', 'demo_link', 'github_link',
        'youtube_link', 'thumbnail_url', 'is_featured', 'views_count'
    ];

    protected $casts = [
        'features' => 'array',
        'tech_stack' => 'array',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'season' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug');
    }
}
