<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';
    const CREATED_AT = 'creationDate';
    const UPDATED_AT = 'updationDate';

    protected $guarded = [];
}
