<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'nomor_surat',
        'judul_surat',
        'jenis_surat',
        'tanggal_surat',
        'instansi_pengirim',
        'ringkasan',
        'file_pdf',
        'kategori_id',
        'user_id',
        'status',
        'file_surat',
        'alasan_penolakan',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
