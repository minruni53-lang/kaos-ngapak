<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanDesain extends Model
{
    protected $table = 'pengajuan_desain';

    protected $primaryKey = 'id_pengajuan';

    protected $fillable = [
        'id_pengguna',
        'nama_desain',
        'deskripsi',
        'gambar_desain',
        'status',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna');
    }
}