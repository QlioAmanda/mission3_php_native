<?php namespace App\Controllers;

use App\Models\TakeModel;
use App\Models\CourseModel;
use App\Models\StudentModel;

class Takes extends BaseController
{
    protected $takeModel;

    public function __construct()
    {
        $this->takeModel = new TakeModel();
    }

    /**
     * Halaman daftar KRS
     * - Student => melihat KRS miliknya sendiri
     * - Admin   => melihat semua data KRS mahasiswa
     */
    public function index()
    {
        $session = session();
        $role = $session->get('role');

        if ($role === 'student') {
            // Cari data mahasiswa berdasarkan user yang sedang login
            $studentModel = new StudentModel();
            $student = $studentModel->where('user_id', $session->get('user_id'))->first();

            if (! $student) {
                return redirect()->to('/forbidden')->with('error', 'Data mahasiswa tidak ditemukan.');
            }

            // Ambil data KRS milik mahasiswa tersebut
            $enrolled = $this->takeModel
                ->select('takes.*, courses.course_name, courses.semester')
                ->join('courses', 'courses.course_id = takes.course_id')
                ->where('takes.student_id', $student['student_id'])
                ->findAll();

            return view('layouts/main', [
                'page' => view('takes/index', [
                    'enrolled' => $enrolled,
                    'student'  => $student
                ])
            ]);
        } 
        else if ($role === 'admin') {
            // Admin melihat semua data KRS
            $enrolled = $this->takeModel
                ->select('takes.*, students.nim, users.full_name, courses.course_name, takes.semester')
                ->join('students', 'students.student_id = takes.student_id')
                ->join('users', 'users.user_id = students.user_id')
                ->join('courses', 'courses.course_id = takes.course_id')
                ->orderBy('students.nim', 'ASC')
                ->findAll();

            return view('layouts/main', [
                'page' => view('takes/admin_index', ['enrolled' => $enrolled])
            ]);
        }

        // Jika role tidak dikenali
        return redirect()->to('/forbidden')->with('error', 'Akses ditolak.');
    }

    /**
     * Halaman untuk mahasiswa memilih mata kuliah yang akan diambil
     */
    public function enroll()
    {
        $session = session();
        if ($session->get('role') !== 'student') {
            return redirect()->to('/forbidden');
        }

        $courseModel = new CourseModel();
        $courses = $courseModel->findAll();

        return view('layouts/main', [
            'page' => view('takes/enroll', ['courses' => $courses])
        ]);
    }

    /**
     * Simpan KRS yang dipilih mahasiswa
     */
    public function store()
    {
        $session = session();
        $studentModel = new StudentModel();

        $student = $studentModel->where('user_id', $session->get('user_id'))->first();

        if (! $student) {
            return redirect()->to('/forbidden')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $course_id = $this->request->getPost('course_id');
        $semester  = $this->request->getPost('semester') ?? date('Y') . '-1';

        try {
            $this->takeModel->insert([
                'student_id' => $student['student_id'],
                'course_id'  => $course_id,
                'semester'   => $semester
            ]);
            session()->setFlashdata('success', 'Berhasil enroll mata kuliah.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal enroll. Mungkin sudah terdaftar.');
        }

        return redirect()->to('/takes');
    }

    /**
     * Batalkan mata kuliah yang sudah diambil
     */
    public function unenroll($id)
    {
        try {
            $this->takeModel->delete($id);
            session()->setFlashdata('success', 'Berhasil batal enroll.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal batal enroll.');
        }

        return redirect()->to('/takes');
    }
}
