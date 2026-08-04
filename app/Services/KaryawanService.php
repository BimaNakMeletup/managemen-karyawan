<?php

namespace App\Services;

use App\Repositories\Contracts\KaryawanRepositoryInterface;
use App\Mail\KaryawanCreatedMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Exception;

class KaryawanService
{
    protected $karyawanRepo;

    public function __construct(KaryawanRepositoryInterface $karyawanRepo)
    {
        $this->karyawanRepo = $karyawanRepo;
    }

    public function getAllKaryawan()
    {
        return $this->karyawanRepo->all();
    }

    public function getKaryawanById($id)
    {
        return $this->karyawanRepo->find($id);
    }

    public function createKaryawan(array $data, $fotoFile = null)
    {
        DB::beginTransaction();
        try {
            if ($fotoFile) {
                $filename = time() . '_' . uniqid() . '.' . $fotoFile->getClientOriginalExtension();
                $path = $fotoFile->storeAs('karyawan', $filename, 'public');
                $data['foto'] = $path;
            }

            $karyawan = $this->karyawanRepo->create($data);

            // Kirim notifikasi email (SMTP / Log)
            try {
                Mail::to($karyawan->email)->send(new KaryawanCreatedMail($karyawan));
            } catch (Exception $e) {
                // Email failure should not break DB transaction if SMTP is unconfigured locally
                logger()->error('Gagal mengirim email: ' . $e->getMessage());
            }

            DB::commit();
            return $karyawan;
        } catch (Exception $e) {
            DB::rollback();
            if (isset($data['foto']) && Storage::disk('public')->exists($data['foto'])) {
                Storage::disk('public')->delete($data['foto']);
            }
            throw $e;
        }
    }

    public function updateKaryawan($id, array $data, $fotoFile = null)
    {
        DB::beginTransaction();
        try {
            $existing = $this->karyawanRepo->find($id);

            if ($fotoFile) {
                // Hapus foto lama jika ada
                if ($existing->foto && Storage::disk('public')->exists($existing->foto)) {
                    Storage::disk('public')->delete($existing->foto);
                }
                $filename = time() . '_' . uniqid() . '.' . $fotoFile->getClientOriginalExtension();
                $path = $fotoFile->storeAs('karyawan', $filename, 'public');
                $data['foto'] = $path;
            }

            $karyawan = $this->karyawanRepo->update($id, $data);
            DB::commit();
            return $karyawan;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function deleteKaryawan($id)
    {
        DB::beginTransaction();
        try {
            $karyawan = $this->karyawanRepo->find($id);
            if ($karyawan->foto && Storage::disk('public')->exists($karyawan->foto)) {
                Storage::disk('public')->delete($karyawan->foto);
            }
            $result = $this->karyawanRepo->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function getDatatableData($request)
    {
        $draw = (int) $request->input('draw', 1);
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $searchValue = $request->input('search.value', '');

        $columns = ['id', 'nip', 'nama', 'email', 'jabatan', 'departemen_id', 'created_at'];
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'desc');

        $totalRecords = \App\Model\T_Karyawan::count();

        $query = $this->karyawanRepo->getDatatableQuery($searchValue, $orderColumn, $orderDir);
        $filteredRecords = $query->count();

        $data = $query->skip($start)->take($length)->get();

        $formattedData = $data->map(function ($item) {
            $fotoUrl = $item->foto ? asset('storage/' . $item->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($item->nama) . '&color=4F46E5&background=E0E7FF';

            return [
                'id' => $item->id,
                'nip' => e($item->nip),
                'nama' => e($item->nama),
                'email' => e($item->email),
                'jabatan' => e($item->jabatan),
                'departemen' => e($item->departemen ? $item->departemen->nama_departemen : '-'),
                'foto' => '<img src="' . $fotoUrl . '" class="rounded-circle" width="40" height="40" style="object-fit:cover;" alt="Foto">',
                'action' => '
                    <a href="' . route('karyawan.edit', $item->id) . '" class="btn btn-primary btn-sm mr-1"><i class="icon-pencil7 mr-1"></i> Edit</a>
                    <button type="button" onclick="deleteKaryawan(' . $item->id . ')" class="btn btn-danger btn-sm"><i class="icon-trash mr-1"></i> Hapus</button>
                '
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $formattedData,
        ]);
    }
}
