<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'user_id');
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class, 'user_id')->whereIn('status', ['approved', 'borrowed']);
    }

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function isMember(): bool
    {
        return $this->member !== null;
    }

    public function isActiveMember(): bool
    {
        return $this->member !== null && $this->member->isActive();
    }
}
