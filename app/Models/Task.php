<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'description',
        'deadline',
        'priority',
        'status',
        'file',
    ];
    
    public function reminders()
{
    return $this->hasMany(Reminder::class);
}
}