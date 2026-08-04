<?php

use Illuminate\Database\Seeder;
use App\User;
use App\Model\M_Departemen;
use App\Model\T_Karyawan;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Sample Karyawan
        $it = M_Departemen::where('kode_departemen', 'IT-001')->first();
        $hr = M_Departemen::where('kode_departemen', 'HR-002')->first();
        $fin = M_Departemen::where('kode_departemen', 'FIN-003')->first();

        $sampleData = [
            [
                'nip' => '199501012023011001',
                'nama' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'jabatan' => 'Senior Backend Developer',
                'departemen_id' => $it ? $it->id : 1,
            ],
            [
                'nip' => '199602152023022002',
                'nama' => 'Siti Rahmawati',
                'email' => 'siti.rahma@example.com',
                'jabatan' => 'HR Specialist',
                'departemen_id' => $hr ? $hr->id : 2,
            ],
            [
                'nip' => '199407202023031003',
                'nama' => 'Ahmad Pratama',
                'email' => 'ahmad.pratama@example.com',
                'jabatan' => 'Finance Analyst',
                'departemen_id' => $fin ? $fin->id : 3,
            ]
        ];

        foreach ($sampleData as $item) {
            T_Karyawan::updateOrCreate(
                ['nip' => $item['nip']],
                $item
            );
        }
    }
}
