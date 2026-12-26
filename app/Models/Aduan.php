<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_tiket', 'nama_warga', 'no_hp', 'kecamatan', 'desa',
        'kategori', 'opd_tujuan', 'uraian', 'foto_bukti',
        'status', 'bukti_selesai', 'catatan_opd', 'sla_deadline'
    ];
}