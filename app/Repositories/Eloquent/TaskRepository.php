<?php

namespace App\Repositories\Eloquent;

use App\Model\T_Task;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    protected $model;

    public function __construct(T_Task $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->with('karyawans')->latest()->get();
    }

    public function find($id)
    {
        return $this->model->with('karyawans')->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $task = $this->find($id);
        $task->update($data);
        return $task;
    }

    public function delete($id)
    {
        $task = $this->find($id);
        return $task->delete();
    }

    public function syncKaryawan($taskId, array $karyawanIds)
    {
        $task = $this->find($taskId);
        return $task->karyawans()->sync($karyawanIds);
    }

    public function getDatatableQuery($search = null, $orderColumn = 'id', $orderDir = 'desc')
    {
        $query = $this->model->with('karyawans');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_task', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
            });
        }

        return $query->orderBy($orderColumn, $orderDir);
    }
}
