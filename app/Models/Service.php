<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Service extends Model
{
    use HasSlug, UseHashids {
        UseHashids::resolveRouteBinding insteadof HasSlug;
    }
    protected $fillable = ['title', 'slug', 'category', 'description', 'starting_price', 'is_active'];
    protected $casts = ['is_active' => 'boolean', 'starting_price' => 'integer'];

    public function requests() { return $this->hasMany(ServiceRequest::class); }
    public function getSlugOptions(): SlugOptions {
        return SlugOptions::create()->generateSlugsFrom('title')->saveSlugsTo('slug');
    }
}
