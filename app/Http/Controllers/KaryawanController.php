<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKaryawanRequest;
use App\Http\Requests\UpdateKaryawanRequest;
use App\Model\M_Departemen;
use App\Services\KaryawanService;
use Illuminate\Http\Request;
use Exception;

class KaryawanController extends Controller
{
    protected $karyawanService;

    public function __construct(KaryawanService $karyawanService)
    {
        $this->middleware('auth');
        $this->karyawanService = $karyawanService;
    }

    public function index()
    {
        return view('karyawan.index');
    }

    public function data(Request $request)
    {
        return $this->karyawanService->getDatatableData($request);
    }

    public function create()
    {
        $departemen = M_Departemen::orderBy('nama_departemen', 'asc')->get();
        return view('karyawan.create', compact('departemen'));
    }

    public function store(StoreKaryawanRequest $request)
    {
        try {
            $data = $request->only(['nip', 'nama', 'email', 'jabatan', 'departemen_id']);
            $this->karyawanService->createKaryawan($data, $request->file('foto'));

            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil ditambahkan dan email notifikasi telah dikirim.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan karyawan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $karyawan = $this->karyawanService->getKaryawanById($id);
        $departemen = M_Departemen::orderBy('nama_departemen', 'asc')->get();
        return view('karyawan.edit', compact('karyawan', 'departemen'));
    }

    public function update(UpdateKaryawanRequest $request, $id)
    {
        try {
            $data = $request->only(['nip', 'nama', 'email', 'jabatan', 'departemen_id']);
            $this->karyawanService->updateKaryawan($id, $data, $request->file('foto'));

            return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui karyawan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $this->karyawanService->deleteKaryawan($id);
            return response()->json(['success' => true, 'message' => 'Data karyawan berhasil dihapus (Soft Delete).']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus karyawan: ' . $e->getMessage()], 500);
        }
    }

    public function restore($id)
    {
        try {
            $this->karyawanService->restoreKaryawan($id);
            return response()->json(['success' => true, 'message' => 'Data karyawan berhasil dikembalikan.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengembalikan karyawan: ' . $e->getMessage()], 500);
        }
    }

    public function exportExcel()
    {
        $karyawan = $this->karyawanService->getAllKaryawan();
        $fileName = 'data_karyawan_' . date('Ymd_His') . '.csv';

        $headers = array(
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('NO', 'NIP', 'NAMA', 'EMAIL', 'JABATAN', 'DEPARTEMEN', 'TANGGAL DAFTAR');

        $callback = function () use ($karyawan, $columns) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);

            $no = 1;
            foreach ($karyawan as $row) {
                fputcsv($file, array(
                    $no++,
                    $row->nip,
                    $row->nama,
                    $row->email,
                    $row->jabatan,
                    $row->departemen ? $row->departemen->nama_departemen : '-',
                    $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '-'
                ));
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $karyawan = $this->karyawanService->getAllKaryawan();
        return view('karyawan.pdf', compact('karyawan'));
    }
}
