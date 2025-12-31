<?php
defined('BASEPATH') or exit('No direct script access allowed');

class KategoriProduk_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->from('ref_kategori_produk');
        return $this->db->get()->result_array();
    }

    //Get Edit Data
    public function getEdit($Id)
    {
        $this->db->from('ref_kategori_produk');
        $this->db->where('Id', $Id);
        return $this->db->get()->result();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ref_kategori_produk', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ref_kategori_produk', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ref_kategori_produk');
        $this->db->where('Kd_Kategori', $Kode);

        return $this->db->get()->num_rows();
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ref_kategori_produk');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
