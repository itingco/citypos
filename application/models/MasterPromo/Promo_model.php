<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Promo_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id, A.Keterangan, A.Kd_Produk, B.Nama, A.Kd_Kategori, A.Merek, A.Tipe, A.Min_Belanja, A.Diskon, A.Durasi');
        $this->db->from('ta_promo A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        return $this->db->get()->result_array();
    }

    // Get Tipe
    public function getMerek()
    {
        $this->db->select('Merek');
        $this->db->group_by('Merek');
        return $this->db->get('ta_produk')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Status, A.Keterangan, A.Kd_Produk, B.Nama, A.Kd_Kategori, A.Merek, A.Tipe, A.Min_Belanja, A.Diskon, A.Durasi');
        $this->db->from('ta_promo A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_promo', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_promo', $data, $where);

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
        $query = $this->db->delete('ta_promo');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
