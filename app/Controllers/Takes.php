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
            $studentModel = new StudentModel();
            $student = $studentModel->where('user_id', $session->get('user_id'))->first();

            if (! $student) {
                return redirect()->to('/forbidden')->with('error', 'Data mahasiswa tidak ditemukan.');
            }

            $enrolled = $this->takeModel
                ->select('takes.*, courses.course_name, courses.credits')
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

        return redirect()->to('/forbidden')->with('error', 'Akses ditolak.');
    }

    /**
     * Halaman untuk mahasiswa memilih mata kuliah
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
     * Simpan KRS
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
        $semester  = $this->request->getPost('semester') ?: (date('Y') . '-1');

        try {
            // 🔎 Cek apakah sudah ada data dengan kombinasi yang sama
            $exists = $this->takeModel
                ->where('student_id', $student['student_id'])
                ->where('course_id', $course_id)
                ->where('semester', $semester)
                ->first();

            if ($exists) {
                session()->setFlashdata('error', 'Mata kuliah ini sudah pernah diambil pada semester tersebut.');
            } else {
                $this->takeModel->insert([
                    'student_id' => $student['student_id'],
                    'course_id'  => $course_id,
                    'semester'   => $semester
                ]);
                session()->setFlashdata('success', 'Berhasil enroll mata kuliah.');
            }
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal enroll: ' . $e->getMessage());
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
            session()->setFlashdata('error', 'Gagal batal enroll: ' . $e->getMessage());
        }

        return redirect()->to('/takes');
    }
}
