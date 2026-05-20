<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    protected $fillable = [
        'user_id',
        'total_task',
        'completed_task',
        'percentage',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}