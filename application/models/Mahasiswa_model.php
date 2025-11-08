<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
   
    public function lihatData()
    {
        //SELECT mahasiswa.*, prodi.nama_prodi FROM
        //mahasiswa LEFT JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi

        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    // Fungsi untuk mendapatkan satu baris data mahasiswa (untuk row_view)
    public function getRow()
    {
        // SELECT * FROM mahasiswa LIMIT 1
        return $this->db->get('mahasiswa')->row();
    }

    // Fungsi untuk mendapatkan data mahasiswa sebagai result (untuk result_view)
    public function getResult()
    {
        // SELECT * FROM mahasiswa
        return $this->db->get('mahasiswa')->result();
    }

    // Fungsi untuk mendapatkan data mahasiswa sebagai result_array (untuk resultarray_view)
    public function getResultArray()
    {
        // SELECT * FROM mahasiswa
        return $this->db->get('mahasiswa')->result_array();
    }

    // Fungsi untuk mendapatkan satu baris data mahasiswa sebagai array (untuk rowarray_view)
    public function getRowArray()
    {
        // SELECT * FROM mahasiswa LIMIT 1
        return $this->db->get('mahasiswa')->row_array();
    }

    public function tambahData($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }


    public function updateData($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('mahasiswa', $data);
    }


    public function hapusData($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('mahasiswa');
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function getById($id)
    {
        $query = $this->db->get_where('mahasiswa', ['id_mahasiswa' => $id]);
        return $query->row();
    }

    public function perbaharui($id, $data)
    {
        return $this->db->update('mahasiswa', $data, ['id_mahasiswa' => $id]);
    }

    public function hapus($id)
    {
        return $this->db->delete('mahasiswa', ['id_mahasiswa' => $id]);
    }
}
