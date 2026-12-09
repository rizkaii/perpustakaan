<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;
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
        // Priority: uploaded file > cover_url > legacy cover > default placeholder
        if ($this->cover_type === 'upload' && $this->cover_upload) {
            return $this->resolveStoredCoverUrl($this->cover_upload);
        }

        if ($this->cover_url) {
            return $this->cover_url;
        }

        if ($this->cover) {
            if (str_starts_with($this->cover, 'http://') || str_starts_with($this->cover, 'https://')) {
                return $this->cover;
            }
            return $this->resolveStoredCoverUrl($this->cover);
        }

        return asset('images/default-book-cover.png');
    }

    /**
     * Resolve relative cover path from public/, public/images/, or storage/app/public/.
     */
    private function resolveStoredCoverUrl(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        if (file_exists(public_path('images/' . $normalized))) {
            return asset('images/' . $normalized);
        }

        if (file_exists(storage_path('app/public/' . $normalized))) {
            return asset('storage/' . $normalized);
        }

        return asset('images/default-book-cover.png');
    }
}
