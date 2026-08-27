<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Model;

class YouTubeVideo extends Model
{
    use UseHashids;
    protected $table = 'youtube_videos';
    protected $fillable = ['title', 'video_id', 'season_number', 'episode_number', 'description'];
}
