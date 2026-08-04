<?php

namespace App\Repositories\Eloquent;

use App\Model\T_Karyawan;
use App\Repositories\Contracts\KaryawanRepositoryInterface;

class KaryawanRepository implements KaryawanRepositoryInterface
{
    protected $model;

    public function __construct(T_Karyawan $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->with('departemen')->latest()->get();
    }

    public function find($id)
    {
        return $this->model->with('departemen')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $karyawan = $this->find($id);
        $karyawan->update($data);
        return $karyawan;
    }

    public function delete($id)
    {
        $karyawan = $this->find($id);
        return $karyawan->delete();
    }

    public function getDatatableQuery($search = null, $orderColumn = 'id', $orderDir = 'desc')
    {
        $query = $this->model->with('departemen');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhereHas('departemen', function ($depQuery) use ($search) {
                      $depQuery->where('nama_departemen', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy($orderColumn, $orderDir);
    }
}
