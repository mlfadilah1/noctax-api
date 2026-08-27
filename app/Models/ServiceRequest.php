<?php

namespace App\Models;

use App\Traits\UseHashids;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use UseHashids;
    protected $fillable = [
        'service_id', 'client_name', 'client_contact', 'project_title',
        'description', 'budget_range', 'deadline', 'attachment_url', 'status'
    ];
    protected $casts = ['deadline' => 'date'];
    public function service() { return $this->belongsTo(Service::class); }
}