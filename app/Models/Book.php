<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'category_id',
        'isbn',
        'stok',
        'cover',
        'cover_url',
        'cover_upload',
        'cover_type',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->whereIn('status', ['approved', 'borrowed']);
    }

    public function getStokTersediaAttribute(): int
    {
        if (array_key_exists('total_dipinjam', $this->attributes)) {
            return max(0, $this->stok - (int) $this->attributes['total_dipinjam']);
        }

        if ($this->relationLoaded('activeBorrowings')) {
            return max(0, $this->stok - $this->activeBorrowings->sum('jumlah'));
        }

        $dipinjam = $this->activeBorrowings()->sum('jumlah');
        return max(0, $this->stok - $dipinjam);
    }

    public function getCoverImageAttribute(): string
    {
        // Priority: upload file > cover_url > legacy cover > placeholder
        if ($this->cover_type === 'upload' && $this->cover_upload) {
            return asset('storage/' . $this->cover_upload);
        }

        if ($this->cover_url) {
            return $this->cover_url;
        }

        if ($this->cover) {
            return asset('storage/' . $this->cover);
        }

        // Generate a gradient placeholder with book initials
        return asset('images/default-book-cover.png');
    }
}
