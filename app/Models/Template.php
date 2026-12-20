<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'event_type_id', 'name', 'slug', 'description', 'thumbnail',
        'style', 'supported_features', 'view_path', 'status', 'sort_order',
    ];

    protected $casts = [
        'supported_features' => 'array',
        'status' => 'boolean',
    ];

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}