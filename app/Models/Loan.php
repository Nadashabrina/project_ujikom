<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_peminjam',
        'user_id',
        'book_id',
        'jumlah',
        'jumlah_baik',
        'jumlah_rusak',
        'jumlah_hilang',
        'jumlah_kembali_baik',
        'jumlah_kembali_rusak',
        'jumlah_kembali_hilang',
        'tanggal_pinjam',
        'tanggal_kembali_target',
        'tanggal_kembali',
        'catatan',
        'alasan_siswa',
        'status_alat',
        'harga_barang',
        'alasan_denda',
        'denda',
        'denda_status',
        'status',
        'return_request_at',
        'validated_at',
        'validated_by'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_target' => 'date',
        'tanggal_kembali' => 'date',
        'return_request_at' => 'datetime',
        'validated_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function dendaPayments()
    {
        return $this->hasMany(DendaPayment::class);
    }

    // Helper methods untuk status denda
    public function hasDenda(): bool
    {
        return $this->denda > 0;
    }

    public function isDendaPaid(): bool
    {
        return $this->denda_status === 'lunas' || ($this->hasDenda() && $this->denda <= 0);
    }

    public function isDendaWaitingVerification(): bool
    {
        return $this->denda_status === 'menunggu_verifikasi';
    }

    public function isDendaWaitingPayment(): bool
    {
        return $this->denda_status === 'menunggu_pembayaran';
    }

    public function isPendingDendaPayment(): bool
    {
        return $this->hasDenda() && ($this->isDendaWaitingPayment() || $this->isDendaWaitingVerification());
    }

    public function getLatestPendingDendaPayment()
    {
        return $this->dendaPayments()
            ->where('status', 'menunggu_verifikasi')
            ->latest('created_at')
            ->first();
    }
}
