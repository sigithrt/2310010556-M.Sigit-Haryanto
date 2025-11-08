<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('prodi_view', $data);
    }

    public function tambah()
    {
        $this->load->view('prodi_tambah');
    }

    public function simpan()
    {
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        ];
        $this->Prodi_model->simpan($data);
        redirect('prodi');
    }

    public function edit($id)
    {
        $data['prodi'] = $this->Prodi_model->getById($id);
        if (!$data['prodi']) {
            redirect('prodi');
        }
        $this->load->view('prodi_edit', $data);
    }

    public function perbaharui()
    {
        $id = $this->input->post('id_prodi');
        $data = [
            'kode_prodi' => $this->input->post('kode_prodi'),
            'nama_prodi' => $this->input->post('nama_prodi')
        ];
        $this->Prodi_model->perbaharui($id, $data);
        redirect('prodi');
    }

    public function hapus($id)
    {
        if ($this->input->post()) {
            $this->Prodi_model->hapus($id);
            redirect('prodi');
        } else {
            $data['prodi'] = $this->Prodi_model->getById($id);
            if (!$data['prodi']) {
                redirect('prodi');
            }
            $this->load->view('prodi_hapus', $data);
        }
    }
}
