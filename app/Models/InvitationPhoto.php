<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationPhoto extends Model
{
    protected $fillable = [
        'invitation_id', 'photo_type', 'photo_path', 'caption',
        'uploaded_by', 'is_approved', 'sort_order',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}