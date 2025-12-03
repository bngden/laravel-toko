<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\KaryawanModel;


class AbsensiKaryawan extends Model
{
    protected $table = 'absensi_karyawan';
    protected $primaryKey = 'id_absensi';
    protected $fillable = [
        
        'tanggal',
        'jam_masuk',
        'jam_keluar',
        'status',
        'keterangan',
    ];

    public function karyawan()
    {
        return $this->belongsTo(KaryawanModel::class, 'id_karyawan');

    }

}
