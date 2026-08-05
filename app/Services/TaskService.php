<?php

namespace App\Services;

use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class TaskService
{
    protected $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function getAllTasks()
    {
        return $this->taskRepository->all();
    }

    public function getTaskById($id)
    {
        return $this->taskRepository->find($id);
    }

    public function createTask(array $data, array $karyawanIds = [])
    {
        DB::beginTransaction();
        try {
            $task = $this->taskRepository->create($data);

            if (!empty($karyawanIds)) {
                $this->taskRepository->syncKaryawan($task->id, $karyawanIds);
            }

            DB::commit();
            return $task;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function updateTask($id, array $data, array $karyawanIds = [])
    {
        DB::beginTransaction();
        try {
            $task = $this->taskRepository->update($id, $data);
            $this->taskRepository->syncKaryawan($id, $karyawanIds);

            DB::commit();
            return $task;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function deleteTask($id)
    {
        DB::beginTransaction();
        try {
            $result = $this->taskRepository->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }
}
