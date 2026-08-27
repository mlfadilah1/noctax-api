<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Article extends Model
{
    use HasFactory, HasSlug, UseHashids {
        UseHashids::resolveRouteBinding insteadof HasSlug;
    }

    protected $fillable = ['title', 'slug', 'content', 'category', 'status', 'published_at', 'views_count'];
    protected $casts = ['views_count' => 'integer', 'published_at' => 'datetime'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug');
    }
}