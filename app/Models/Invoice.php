<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = ['id'];

    public function contract() { return $this->belongsTo(Contract::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}