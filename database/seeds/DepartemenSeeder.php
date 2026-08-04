<?php

use Illuminate\Database\Seeder;
use App\Model\M_Departemen;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $departemen = [
            ['kode_departemen' => 'IT-001', 'nama_departemen' => 'Information Technology'],
            ['kode_departemen' => 'HR-002', 'nama_departemen' => 'Human Resources'],
            ['kode_departemen' => 'FIN-003', 'nama_departemen' => 'Finance & Accounting'],
            ['kode_departemen' => 'MKT-004', 'nama_departemen' => 'Marketing & Sales'],
            ['kode_departemen' => 'OPS-005', 'nama_departemen' => 'Operations'],
        ];

        foreach ($departemen as $dep) {
            M_Departemen::updateOrCreate(
                ['kode_departemen' => $dep['kode_departemen']],
                ['nama_departemen' => $dep['nama_departemen']]
            );
        }
    }
}
