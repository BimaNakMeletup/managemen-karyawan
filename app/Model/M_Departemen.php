<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class M_Departemen extends Model
{
    use SoftDeletes;

    protected $table = 'm_departemen';

    protected $fillable = [
        'kode_departemen',
        'nama_departemen',
    ];

    /**
     * Relasi ke T_Karyawan (One to Many)
     */
    public function karyawan()
    {
        return $this->hasMany(T_Karyawan::class, 'departemen_id', 'id');
    }
}
