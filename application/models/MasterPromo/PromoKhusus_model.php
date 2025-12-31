<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PromoKhusus_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Diskon, A.Min_Belanja, A.Status, B.Nama AS Nama_Produk');
        $this->db->from('ta_pk A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'INNER');
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Diskon, A.Min_Belanja, A.Status, B.Nama AS Nama_Produk');
        $this->db->from('ta_pk A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'INNER');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_pk', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_pk', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ta_pk');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_pk');
        $this->db->where('Kd_Paket', $Kode);

        return $this->db->get()->num_rows();
    }
}
