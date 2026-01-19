<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'tblcomplaints';
    protected $primaryKey = 'complaintNumber';
    const CREATED_AT = 'regDate';
    const UPDATED_AT = 'lastUpdationDate';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
