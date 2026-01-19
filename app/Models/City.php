<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $table = 'city';
    const CREATED_AT = 'postingDate';
    const UPDATED_AT = 'updationDate';

    protected $guarded = [];

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }
}
