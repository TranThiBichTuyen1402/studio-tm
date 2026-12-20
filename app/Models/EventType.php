<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventType extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'icon', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function templates()
    {
        return $this->hasMany(Template::class);
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}