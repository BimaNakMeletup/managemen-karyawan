<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class T_Task extends Model
{
    use SoftDeletes;

    protected $table = 't_task';

    protected $fillable = [
        'nama_task',
        'deskripsi',
        'status',
        'deadline',
        'poin',
    ];

    /**
     * Relasi Many to Many ke T_Karyawan
     */
    public function karyawans()
    {
        return $this->belongsToMany(T_Karyawan::class, 't_karyawan_task', 'task_id', 'karyawan_id')
                    ->withTimestamps();
    }
}
