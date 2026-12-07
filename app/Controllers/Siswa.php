<?php

namespace App\Controllers;

use App\Models\SiswaModel;

class Siswa extends BaseController
{
    protected SiswaModel $siswa;

    public function __construct()
    {
        $this->siswa = new SiswaModel();
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));

        if ($q !== '') {
            $this->siswa->groupStart()
                ->like('nama', $q)->orLike('nis', $q)->orLike('alamat', $q)
                ->groupEnd();
        }

        return view('siswa/index', [
            'title'  => 'Data Siswa',
            'siswa'  => $this->siswa->orderBy('nama')->paginate(10),
            'pager'  => $this->siswa->pager,
            'q'      => $q,
            'total'  => $this->siswa->countAllResults(),
            'jmlL'   => $this->siswa->where('jenis_kelamin', 'L')->countAllResults(),
            'jmlP'   => $this->siswa->where('jenis_kelamin', 'P')->countAllResults(),
        ]);
    }

    public function create()
    {
        return view('siswa/form', ['title' => 'Tambah Siswa', 'row' => null]);
    }

    public function store()
    {
        $data = $this->request->getPost(['nis', 'nama', 'jenis_kelamin', 'kelas', 'alamat', 'no_hp']);

        if (! $this->siswa->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->siswa->errors());
        }

        return redirect()->to('siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->siswa->find($id) ?? throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return view('siswa/form', ['title' => 'Edit Siswa', 'row' => $row]);
    }

    public function update(int $id)
    {
        $data       = $this->request->getPost(['nis', 'nama', 'jenis_kelamin', 'kelas', 'alamat', 'no_hp']);
        $data['id'] = $id;

        if (! $this->siswa->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->siswa->errors());
        }

        return redirect()->to('siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->siswa->delete($id);

        return redirect()->to('siswa')->with('success', 'Data siswa berhasil dihapus.');
    }
}
