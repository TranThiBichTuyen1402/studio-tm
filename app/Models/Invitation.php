<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    protected $fillable = [
        'user_id', 'event_type_id', 'template_id', 'title', 'slug',
        'greeting_message', 'detailed_description', 'cover_image',
        'background_music', 'start_time', 'end_time', 'lunar_date',
        'venue_name', 'address', 'map_link', 'capacity', 'extra_data',
        'status', 'published_at',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'published_at' => 'datetime',
        'extra_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function partyTables()
    {
        return $this->hasMany(PartyTable::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function schedules()
    {
        return $this->hasMany(EventSchedule::class)->orderBy('sort_order');
    }

    public function photos()
    {
        return $this->hasMany(InvitationPhoto::class)->orderBy('sort_order');
    }

    public function tasks()
    {
        return $this->hasMany(PreparationTask::class);
    }
}