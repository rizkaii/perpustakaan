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

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $this->foto), '/');

        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        if (file_exists(public_path('images/' . $normalized))) {
            return asset('images/' . $normalized);
        }

        if (file_exists(storage_path('app/public/' . $normalized))) {
            return asset('storage/' . $normalized);
        }

        return null;
    }

    public function generateNoAnggota(): string
    {
        $year = date('Y');
        $prefix = 'M-' . $year . '-';
        $latest = self::where('no_anggota', 'like', $prefix . '%')->orderByDesc('id')->first();

        $number = $latest ? intval(substr($latest->no_anggota, -4)) + 1 : 1;

        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}
