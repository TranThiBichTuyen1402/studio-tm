<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'invitation_id', 'party_table_id', 'guest_name', 'phone', 'email',
        'guest_group', 'attendance_status', 'guest_count', 'wishes',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function partyTable()
    {
        return $this->belongsTo(PartyTable::class);
    }
}