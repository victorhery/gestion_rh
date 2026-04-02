<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['user_id', 'date', 'check_in', 'check_out', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

