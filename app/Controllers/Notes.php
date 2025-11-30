<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NoteModel;
use App\Libraries\XorCrypto;

class Notes extends BaseController
{
    // Kunci rahasia XOR
   private string $secretKey = 'kunci-rahasia-xor-tugas-kripto';

    public function index()
    {
        $model = new NoteModel();

        $notes = $model->orderBy('created_at', 'DESC')->findAll();

        // Tambahkan field plaintext untuk ditampilkan
        foreach ($notes as &$note) {
            $note['secret_plain'] = XorCrypto::decrypt($note['secret_enc'], $this->secretKey);
        }

        return view('notes/index', [
            'notes' => $notes,
        ]);
    }

    public function create()
    {
        return view('notes/create', [
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function store()
    {
        $validationRules = [
            'title' => 'required',
            'secret' => 'required',
        ];

        if (! $this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title  = $this->request->getPost('title');
        $secret = $this->request->getPost('secret');

        $cipher = XorCrypto::encrypt($secret, $this->secretKey);

        $model = new NoteModel();
        $model->insert([
            'title'      => $title,
            'secret_enc' => $cipher,
        ]);

        return redirect()->to('/notes')->with('message', 'Data berhasil disimpan.');
    }

    public function edit($id = null)
    {
        $model = new NoteModel();
        $note  = $model->find($id);

        if (! $note) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data tidak ditemukan');
        }

        // Dekripsi untuk ditampilkan di form
        $note['secret_plain'] = XorCrypto::decrypt($note['secret_enc'], $this->secretKey);

        return view('notes/edit', [
            'note'       => $note,
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function update($id = null)
    {
        $validationRules = [
            'title'  => 'required',
            'secret' => 'required',
        ];

        if (! $this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title  = $this->request->getPost('title');
        $secret = $this->request->getPost('secret');

        $cipher = XorCrypto::encrypt($secret, $this->secretKey);

        $model = new NoteModel();
        $model->update($id, [
            'title'      => $title,
            'secret_enc' => $cipher,
        ]);

        return redirect()->to('/notes')->with('message', 'Data berhasil diupdate.');
    }

    public function delete($id = null)
    {
        $model = new NoteModel();
        $model->delete($id);

        return redirect()->to('/notes')->with('message', 'Data berhasil dihapus.');
    }
}
