<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $guarded = ['id'];

    public function kost()
    {
        return $this->belongsTo(Kost::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}