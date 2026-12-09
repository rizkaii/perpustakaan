<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;
use App\Models\FineSetting;

class Borrowing extends Model
{
    protected $fillable = [
        'kode_peminjaman',
        'user_id',
        'book_id',
        'jumlah',
        'tanggal_peminjaman',
        'tanggal_jatuh_tempo',
        'tanggal_pengembalian',
        'status',
        'hari_terlambat',
        'denda',
        'catatan_admin',
        'approved_by',
        'approved_at',
        'returned_by',
        'returned_at',
    ];

    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_pengembalian' => 'date',
        'approved_at' => 'datetime',
        'returned_at' => 'datetime',
        'denda' => 'decimal:2',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'user_id', 'user_id');
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id')->withTrashed();
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    // Helper Methods
    public function generateKodePeminjaman(): string
    {
        $date = now()->format('Ymd');
        $latest = self::whereDate('created_at', now()->toDateString())
            ->latest('id')
            ->first();
        
        $number = $latest ? intval(substr($latest->kode_peminjaman, -3)) + 1 : 1;
        
        return 'BP-' . $date . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function hitungDenda(): void
    {
        if ($this->status !== 'returned' || !$this->tanggal_pengembalian) {
            return;
        }

        $jatuhTempo    = Carbon::parse($this->tanggal_jatuh_tempo);
        $tanggalKembali = Carbon::parse($this->tanggal_pengembalian);
        $gracePeriod   = FineSetting::gracePeriod();

        // Grace period: add tolerance days to due date
        $efektifJatuhTempo = $jatuhTempo->copy()->addDays($gracePeriod);

        if ($tanggalKembali->gt($efektifJatuhTempo)) {
            $hariTerlambat = $efektifJatuhTempo->diffInDays($tanggalKembali);
            $dendaPerHari  = FineSetting::dendaPerHari();
            $dendaMaksimal = FineSetting::dendaMaksimal();

            $totalDenda = $hariTerlambat * $dendaPerHari;

            // Apply cap if set
            if ($dendaMaksimal > 0) {
                $totalDenda = min($totalDenda, $dendaMaksimal);
            }

            $this->hari_terlambat = $hariTerlambat;
            $this->denda          = $totalDenda;
        } else {
            $this->hari_terlambat = 0;
            $this->denda          = 0;
        }
    }

    /**
     * Calculate estimated fine for a currently active borrowing (not yet returned).
     */
    public function estimasiDenda(): int
    {
        $jatuhTempo  = Carbon::parse($this->tanggal_jatuh_tempo);
        $today       = now();
        $gracePeriod = FineSetting::gracePeriod();

        $efektifJatuhTempo = $jatuhTempo->copy()->addDays($gracePeriod);

        if ($today->gt($efektifJatuhTempo)) {
            $hariTerlambat = $efektifJatuhTempo->diffInDays($today);
            $totalDenda    = $hariTerlambat * FineSetting::dendaPerHari();
            $dendaMaksimal = FineSetting::dendaMaksimal();

            if ($dendaMaksimal > 0) {
                $totalDenda = min($totalDenda, $dendaMaksimal);
            }

            return $totalDenda;
        }

        return 0;
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isBorrowed(): bool
    {
        return $this->status === 'borrowed';
    }

    public function isReturned(): bool
    {
        return $this->status === 'returned';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isTerlambat(): bool
    {
        if ($this->isReturned()) {
            return $this->hari_terlambat > 0;
        }
        
        // Cek jika masih dipinjam dan sudah melewati jatuh tempo
        if ($this->isBorrowed()) {
            return now()->gt($this->tanggal_jatuh_tempo);
        }
        
        return false;
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-700',
            'approved' => 'bg-blue-100 text-blue-700',
            'borrowed' => 'bg-purple-100 text-purple-700',
            'returned' => 'bg-green-100 text-green-700',
            'rejected' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'borrowed' => 'Sedang Dipinjam',
            'returned' => 'Sudah Dikembalikan',
            'rejected' => 'Ditolak',
            default => 'Tidak Diketahui',
        };
    }
}
