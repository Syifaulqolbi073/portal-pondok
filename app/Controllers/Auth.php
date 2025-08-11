<?php namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'post') {
            $session = session();
            $model = new UserModel();
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $data = $model->where('username', $username)->first();

            if ($data) {
                if (password_verify($password, $data['password'])) {
                    $session->set([
                        'username' => $data['username'],
                        'role'     => $data['role'],
                        'logged_in'=> true
                    ]);

                    return redirect()->to('/dashboard');
                } else {
                    $session->setFlashdata('msg', 'Password salah');
                }
            } else {
                $session->setFlashdata('msg', 'Username tidak ditemukan');
            }
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
