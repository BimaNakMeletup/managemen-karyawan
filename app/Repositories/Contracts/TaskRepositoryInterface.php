<?php

namespace App\Repositories\Contracts;

interface TaskRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function syncKaryawan($taskId, array $karyawanIds);
    public function getDatatableQuery($search = null, $orderColumn = 'id', $orderDir = 'desc');
}
