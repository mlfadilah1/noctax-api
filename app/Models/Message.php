<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use UseHashids;
    protected $fillable = ['sender_name', 'sender_contact', 'subject', 'message', 'is_read'];
    protected $casts = ['is_read' => 'boolean'];
}
