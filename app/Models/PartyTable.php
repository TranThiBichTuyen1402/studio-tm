<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyTable extends Model
{
    protected $fillable = ['invitation_id', 'table_name', 'capacity', 'note'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }
}