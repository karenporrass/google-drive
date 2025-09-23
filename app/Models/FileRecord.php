<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileRecord extends Model
{
    protected $fillable = [
        'original_name',
        'mime',
        'size',
        'uploaded_at',
        'user_id',
        'drive_id'
    ];
}
