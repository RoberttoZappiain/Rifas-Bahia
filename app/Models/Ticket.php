<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
public function raffle()
{
    return $this->belongsTo(Raffle::class);
}

public function payment()
{
    return $this->belongsTo(Payment::class);
}}
