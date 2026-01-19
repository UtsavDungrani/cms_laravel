<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLog extends Model
{
    use HasFactory;

    protected $table = 'userlog';
    const CREATED_AT = 'loginTime';
    const UPDATED_AT = null;

    protected $guarded = [];
}
