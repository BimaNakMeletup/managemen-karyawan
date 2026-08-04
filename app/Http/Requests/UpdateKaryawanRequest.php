<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKaryawanRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('karyawan');

        return [
            'nip' => 'required|string|max:50|unique:t_karyawan,nip,' . $id . ',id,deleted_at,NULL',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:t_karyawan,email,' . $id . ',id,deleted_at,NULL',
            'jabatan' => 'required|string|max:100',
            'departemen_id' => 'required|exists:m_departemen,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nama.required' => 'Nama karyawan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'departemen_id.required' => 'Departemen wajib dipilih.',
            'departemen_id.exists' => 'Departemen tidak valid.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
