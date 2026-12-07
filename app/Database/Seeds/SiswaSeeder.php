<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $data = [
            ['nis' => '2026001', 'nama' => 'Andi Pratama',   'jenis_kelamin' => 'L', 'kelas' => '12 D4', 'alamat' => 'Bandung', 'no_hp' => '081234567801'],
            ['nis' => '2026002', 'nama' => 'Siti Rahmawati', 'jenis_kelamin' => 'P', 'kelas' => '12 D4', 'alamat' => 'Cimahi',  'no_hp' => '081234567802'],
            ['nis' => '2026003', 'nama' => 'Budi Santoso',   'jenis_kelamin' => 'L', 'kelas' => '12 D4', 'alamat' => 'Bandung', 'no_hp' => '081234567803'],
        ];
        foreach ($data as &$row) {
            $row['created_at'] = $row['updated_at'] = $now;
        }
        $this->db->table('siswa')->insertBatch($data);
    }
}
