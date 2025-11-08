<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');
        $this->load->model('Prodi_model');
    }


    public function index()
    {

        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();


        $this->load->view('mahasiswa_view', $data);
    }

    // Method untuk row_view
    public function row()
    {
        // Ambil satu baris data dari model
        $data['row'] = $this->Mahasiswa_model->getRow();

        // Tampilkan ke view
        $this->load->view('row_view', $data);
    }

    // Method untuk result_view
    public function result()
    {
        // Ambil data sebagai result dari model
        $data['result'] = $this->Mahasiswa_model->getResult();

        // Tampilkan ke view
        $this->load->view('result_view', $data);
    }

    // Method untuk resultarray_view
    public function resultarray()
    {
        // Ambil data sebagai result_array dari model
        $data['resultarray'] = $this->Mahasiswa_model->getResultArray();

        // Tampilkan ke view
        $this->load->view('resultarray_view', $data);
    }

    // Method untuk rowarray_view
    public function rowarray()
    {
        // Ambil satu baris data sebagai array dari model
        $data['rowarray'] = $this->Mahasiswa_model->getRowArray();

        // Tampilkan ke view
        $this->load->view('rowarray_view', $data);
    }

    public function hello_mvc()
    {
        echo "Hello, ini adalah contoh method tambahan di controller Mahasiswa!";
    }

    public function tambah()
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $this->load->view('mahasiswa_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'nim' => $this->input->post('nim'),
            'nama_mhs' => $this->input->post('nama_mhs'),
            'id_prodi' => $this->input->post('id_prodi')
        ];

        $this->Mahasiswa_model->simpan($data);
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['prodi'] = $this->Prodi_model->lihatData();
        $data['mahasiswa'] = $this->Mahasiswa_model->getById($id);
        if (!$data['mahasiswa']) {
            redirect('mahasiswa');
        }
        $this->load->view('mahasiswa_edit', $data);
    }

    public function perbaharui($id)
    {
        $data = [
            'nim' => $this->input->post('nim'),
            'nama_mhs' => $this->input->post('nama_mhs'),
            'id_prodi' => $this->input->post('id_prodi')
        ];

        $this->Mahasiswa_model->perbaharui($id, $data);
        redirect('mahasiswa');
    }

    public function hapus($id)
    {
        $this->Mahasiswa_model->hapus($id);
        redirect('mahasiswa');
    }

    public function cetak()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatData();
        $this->load->view('mahasiswa_print', $data);
    }
}
