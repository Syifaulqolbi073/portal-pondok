<?php namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = session()->get('role');

        if ($role == 'admin') {
            return view('dashboard/admin');
        } elseif ($role == 'guru') {
            return view('dashboard/guru');
        } elseif ($role == 'santri') {
            return view('dashboard/santri');
        } else {
            return redirect()->to('/login');
        }
    }
}
