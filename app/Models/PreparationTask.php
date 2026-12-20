<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreparationTask extends Model
{
    protected $fillable = [
        'invitation_id', 'assignee_name', 'title', 'description', 'due_date', 'status',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}