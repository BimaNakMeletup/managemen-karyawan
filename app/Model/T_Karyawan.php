<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class T_Karyawan extends Model
{
    use SoftDeletes;

    protected $table = 't_karyawan';

    protected $fillable = [
        'departemen_id',
        'nip',
        'nama',
        'email',
        'jabatan',
        'foto',
    ];

    /**
     * Relasi ke M_Departemen (Many to One)
     */
    public function departemen()
    {
        return $this->belongsTo(M_Departemen::class, 'departemen_id', 'id');
    }
}
