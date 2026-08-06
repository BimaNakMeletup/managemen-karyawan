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
                $folder = 'karyawan/' . date('Y/m/d');
                $filename = time() . '_' . uniqid() . '.' . $fotoFile->getClientOriginalExtension();
                $path = $fotoFile->storeAs($folder, $filename, 'public');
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
                $folder = 'karyawan/' . date('Y/m/d');
                $filename = time() . '_' . uniqid() . '.' . $fotoFile->getClientOriginalExtension();
                $path = $fotoFile->storeAs($folder, $filename, 'public');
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
            $result = $this->karyawanRepo->delete($id);
            DB::commit();
            return $result;
        } catch (Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function restoreKaryawan($id)
    {
        DB::beginTransaction();
        try {
            $result = $this->karyawanRepo->restore($id);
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
        $status = $request->input('status', 'active');

        $columns = ['id', 'nip', 'nama', 'email', 'jabatan', 'departemen_id', 'created_at'];
        $orderColumnIndex = $request->input('order.0.column', 0);
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';
        $orderDir = $request->input('order.0.dir', 'desc');

        $totalRecords = \App\Model\T_Karyawan::count();
        $trashedCount = \App\Model\T_Karyawan::onlyTrashed()->count();

        $query = $this->karyawanRepo->getDatatableQuery($searchValue, $orderColumn, $orderDir, $status);
        $filteredRecords = $query->count();

        $data = $query->skip($start)->take($length)->get();

        $formattedData = $data->map(function ($item) {
            $fotoUrl = $item->foto ? asset('storage/' . $item->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($item->nama) . '&color=4F46E5&background=E0E7FF';
            $namaEscaped = e($item->nama);
            $deptName = $item->departemen ? e($item->departemen->nama_departemen) : '-';
            $isTrashed = $item->trashed();

            if ($isTrashed) {
                $actionButtons = '
                    <button type="button" class="btn btn-outline-success btn-sm btn-icon rounded-pill shadow-sm px-2.5 py-1 btn-restore-karyawan" data-id="' . $item->id . '" data-nama="' . $namaEscaped . '" data-popup="tooltip" title="Kembalikan Data">
                        <i class="icon-undo2 mr-1"></i> Restore
                    </button>
                ';
            } else {
                $actionButtons = '
                    <div class="d-inline-flex">
                        <a href="' . route('karyawan.edit', $item->id) . '" class="btn btn-outline-primary btn-sm btn-icon rounded-pill mr-1 shadow-sm px-2.5 py-1" data-popup="tooltip" title="Edit Data">
                            <i class="icon-pencil7 mr-1"></i> Edit
                        </a>
                        <button type="button" class="btn btn-outline-danger btn-sm btn-icon rounded-pill shadow-sm px-2.5 py-1 btn-delete-karyawan" data-id="' . $item->id . '" data-nama="' . $namaEscaped . '" data-popup="tooltip" title="Hapus Data">
                            <i class="icon-trash mr-1"></i> Hapus
                        </button>
                    </div>
                ';
            }

            $poinBadge = '<span class="badge badge-warning text-dark font-weight-bold ml-2" data-popup="tooltip" title="Total Poin Tugas Completed"><i class="icon-star-full2 text-warning-800 mr-1"></i>' . $item->total_poin . ' Pts</span>';

            return [
                'id' => $item->id,
                'nip' => '<span class="badge badge-light text-primary font-weight-bold p-2" style="font-family: SFMono-Regular,Menlo,Monaco,Consolas,monospace; font-size: 12px; letter-spacing: 0.5px;">' . e($item->nip) . '</span>',
                'nama' => '<div class="font-weight-semibold text-dark">' . $namaEscaped . $poinBadge . ($isTrashed ? ' <span class="badge badge-danger ml-1">Soft Deleted</span>' : '') . '</div>',
                'email' => '<a href="mailto:' . e($item->email) . '" class="text-secondary"><i class="icon-mail5 mr-1 font-size-xs text-muted"></i>' . e($item->email) . '</a>',
                'jabatan' => '<span class="badge badge-primary-100 text-indigo font-weight-semibold px-2 py-1"><i class="icon-vcard mr-1"></i>' . e($item->jabatan) . '</span>',
                'departemen' => '<span class="badge badge-light border-indigo text-indigo px-2.5 py-1 font-weight-semibold"><i class="icon-office mr-1 text-indigo-400"></i>' . $deptName . '</span>',
                'foto' => '<div class="d-inline-block position-relative"><img src="' . $fotoUrl . '" class="rounded-circle shadow-sm border border-light" width="44" height="44" style="object-fit:cover;" alt="Foto"></div>',
                'action' => $actionButtons
            ];
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $status === 'trashed' ? $trashedCount : $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'activeCount' => $totalRecords,
            'trashedCount' => $trashedCount,
            'data' => $formattedData,
        ]);
    }
}
