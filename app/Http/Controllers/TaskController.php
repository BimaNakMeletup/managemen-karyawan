<?php

namespace App\Http\Controllers;

use App\Model\T_Karyawan;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Exception;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->middleware('auth');
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = $this->taskService->getAllTasks();
        return view('task.index', compact('tasks'));
    }

    public function create()
    {
        $karyawans = T_Karyawan::orderBy('nama', 'asc')->get();
        return view('task.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_task'    => 'required|string|max:150',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'deadline'     => 'nullable|date',
            'poin'         => 'nullable|integer|min:0',
            'karyawan_ids' => 'nullable|array',
            'karyawan_ids.*' => 'exists:t_karyawan,id',
        ]);

        try {
            $data = $request->only(['nama_task', 'deskripsi', 'status', 'deadline', 'poin']);
            $karyawanIds = $request->input('karyawan_ids', []);

            $this->taskService->createTask($data, $karyawanIds);

            return redirect()->route('task.index')->with('success', 'Tugas baru berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan tugas: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $task = $this->taskService->getTaskById($id);
        $karyawans = T_Karyawan::orderBy('nama', 'asc')->get();
        $selectedKaryawanIds = $task->karyawans->pluck('id')->toArray();

        return view('task.edit', compact('task', 'karyawans', 'selectedKaryawanIds'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_task'    => 'required|string|max:150',
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:Pending,In Progress,Completed',
            'deadline'     => 'nullable|date',
            'poin'         => 'nullable|integer|min:0',
            'karyawan_ids' => 'nullable|array',
            'karyawan_ids.*' => 'exists:t_karyawan,id',
        ]);

        try {
            $data = $request->only(['nama_task', 'deskripsi', 'status', 'deadline', 'poin']);
            $karyawanIds = $request->input('karyawan_ids', []);

            $this->taskService->updateTask($id, $data, $karyawanIds);

            return redirect()->route('task.index')->with('success', 'Data tugas berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui tugas: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->taskService->deleteTask($id);
            return redirect()->route('task.index')->with('success', 'Tugas berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus tugas: ' . $e->getMessage());
        }
    }
}
