<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintRemark extends Model
{
    use HasFactory;

    protected $table = 'complaintremark';
    const CREATED_AT = 'remarkDate';
    const UPDATED_AT = null;

    protected $guarded = [];
}
