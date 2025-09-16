<?php namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\UserModel;

class Students extends BaseController
{
    protected $studentModel;
    protected $userModel;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->userModel    = new UserModel();
    }

    // daftar mahasiswa
    public function index()
    {
        $students = $this->studentModel->getWithUser();
        echo view('layouts/main', [
            'page' => view('students/index', ['students' => $students])
        ]);
    }

    // form tambah mahasiswa
    public function create()
    {
        // ambil user yang rolenya student, supaya bisa dipasangkan
        $users = $this->userModel->where('role', 'student')->findAll();

        echo view('layouts/main', [
            'page' => view('students/create', ['users' => $users])
        ]);
    }

    // simpan mahasiswa baru
    public function store()
    {
        $data = [
            'user_id'    => $this->request->getPost('user_id'),
            'nim'        => $this->request->getPost('nim'),
            'entry_year' => $this->request->getPost('entry_year'),
            'major'      => $this->request->getPost('major')
        ];

        try {
            $this->studentModel->insert($data);
            session()->setFlashdata('success', 'Mahasiswa berhasil ditambahkan.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambahkan mahasiswa: '.$e->getMessage());
        }

        return redirect()->to('/students');
    }

    // hapus mahasiswa
    public function delete($id)
    {
        try {
            $this->studentModel->delete($id);
            session()->setFlashdata('success', 'Mahasiswa berhasil dihapus.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menghapus mahasiswa.');
        }
        return redirect()->to('/students');
    }
}
