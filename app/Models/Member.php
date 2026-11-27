<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'no_anggota',
        'email',
        'no_telp',
        'alamat',
        'foto',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'user_id', 'user_id');
    }

    public function activeBorrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'user_id', 'user_id')->whereIn('status', ['approved', 'borrowed']);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function generateNoAnggota(): string
    {
        $year = date('Y');
        $latest = self::whereYear('created_at', $year)->latest('id')->first();
        
        $number = $latest ? intval(substr($latest->no_anggota, -4)) + 1 : 1;
        
        return 'M-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
