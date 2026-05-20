<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// TAMBAHKAN INI
use App\Models\Task;
use App\Models\Schedule;
use App\Models\Progress;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // RELATION TASKS
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // RELATION SCHEDULES
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // RELATION PROGRESS
    public function progress()
    {
        return $this->hasOne(Progress::class);
    }

    public function isAdmin(): bool
{
    return $this->role === 'admin';
}
}