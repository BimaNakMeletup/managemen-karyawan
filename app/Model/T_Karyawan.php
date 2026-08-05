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

        /**
     * Relasi Many to Many ke T_Task
     */
    public function tasks()
    {
        return $this->belongsToMany(T_Task::class, 't_karyawan_task', 'karyawan_id', 'task_id')
                    ->withTimestamps();
    }

    /**
     * Hitung total poin dari tugas yang berstatus Completed
     */
    public function getTotalPoinAttribute()
    {
        return $this->tasks()->where('status', 'Completed')->sum('poin');
    }
}
