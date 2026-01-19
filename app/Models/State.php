<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'state';
    const CREATED_AT = 'postingDate';
    const UPDATED_AT = 'updationDate';

    protected $guarded = [];
}
