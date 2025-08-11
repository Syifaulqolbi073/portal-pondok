<?php namespace App\Controllers;

use App\Models\SantriModel;

class Santri extends BaseController
{
    public function index()
    {
        $model = new SantriModel();
        $data['santri'] = $model->findAll();
        return view('santri/index', $data);
    }

    public function create()
    {
        if ($this->request->getMethod() === 'post') {
            $model = new SantriModel();
            $model->save([
                'nama'         => $this->request->getPost('nama'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir'    => $this->request->getPost('tgl_lahir'),
                'alamat'       => $this->request->getPost('alamat'),
                'nama_wali'    => $this->request->getPost('nama_wali')
            ]);
            return redirect()->to('/santri');
        }
        return view('santri/create');
    }

    public function edit($id)
    {
        $model = new SantriModel();
        if ($this->request->getMethod() === 'post') {
            $model->update($id, [
                'nama'         => $this->request->getPost('nama'),
                'tempat_lahir' => $this->request->getPost('tempat_lahir'),
                'tgl_lahir'    => $this->request->getPost('tgl_lahir'),
                'alamat'       => $this->request->getPost('alamat'),
                'nama_wali'    => $this->request->getPost('nama_wali')
            ]);
            return redirect()->to('/santri');
        }
        $data['santri'] = $model->find($id);
        return view('santri/edit', $data);
    }

    public function delete($id)
    {
        $model = new SantriModel();
        $model->delete($id);
        return redirect()->to('/santri');
    }
}
