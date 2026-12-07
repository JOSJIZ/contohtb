<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table          = 'siswa';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $allowedFields  = ['nis', 'nama', 'jenis_kelamin', 'kelas', 'alamat', 'no_hp'];

    protected $validationRules = [
        'id'            => 'permit_empty|is_natural_no_zero',
        'nis'           => 'required|numeric|max_length[20]|is_unique[siswa.nis,id,{id}]',
        'nama'          => 'required|min_length[3]|max_length[100]',
        'jenis_kelamin' => 'required|in_list[L,P]',
        'kelas'         => 'required|max_length[20]',
        'no_hp'         => 'permit_empty|numeric|max_length[20]',
    ];

    protected $validationMessages = [
        'nis'  => ['is_unique' => 'NIS sudah terdaftar.', 'required' => 'NIS wajib diisi.', 'numeric' => 'NIS harus berupa angka.'],
        'nama' => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 3 karakter.'],
    ];
}
