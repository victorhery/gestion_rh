<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leave extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'type', 'start_date', 'end_date', 'reason', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
