<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;

    protected $table = 'subcategory';
    const CREATED_AT = 'creationDate';
    const UPDATED_AT = 'updationDate';

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryid');
    }
}
