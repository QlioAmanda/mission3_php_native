<?php namespace App\Controllers;
use App\Models\UserModel;
use App\Models\StudentModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) return redirect()->to('/');

        echo view('layouts/main', ['page' => view('auth/login')]);
    }

    public function attempt()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // set session
            $session->set([
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'full_name' => $user['full_name'],
                'logged_in' => true
            ]);

            return redirect()->to('/');
        } else {
            $session->setFlashdata('error', 'Username atau password salah');
            return redirect()->back();
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        // show thank you page (simple)
        echo view('layouts/main', ['page' => view('auth/logout')]);
    }
}
