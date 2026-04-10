<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    protected $primaryKey = 'id_pelaporan';

    protected $fillable = [
        'nis', 'id_kategori', 'lokasi', 'kelas_lokasi', 'ket', 'status', 'feedback'
    ];

    // Status constants
    const STATUS_MENUNGGU = 'Menunggu';
    const STATUS_PROSES   = 'Proses';
    const STATUS_SELESAI  = 'Selesai';

    public static function statusList(): array
    {
        return [self::STATUS_MENUNGGU, self::STATUS_PROSES, self::STATUS_SELESAI];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nis', 'nis');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function updateStatus(string $status): bool
    {
        return $this->update(['status' => $status]);
    }

    public function tambahFeedback(string $feedback): bool
    {
        return $this->update(['feedback' => $feedback]);
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getFeedback(): ?string
    {
        return $this->feedback;
    }
}
