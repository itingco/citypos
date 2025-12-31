<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penyesuaian_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ta_penyesuaian')->result_array();
    }

    // Get Produk Yang Pernah Diterima
    public function getProduk()
    {
        $this->db->select('A.Kd_Produk, B.Nama AS Nama_Produk, B.Satuan');
        $this->db->from('ta_rinc_penerimaan A');
        $this->db->JOIN('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT JOIN');

        return $this->db->get()->result_array();
    }

    // Get Edit Produk Yang Pernah Diterima
    public function getEdit($Id)
    {
        $this->db->where('No_Adjust', $Id);
        return $this->db->get('ta_penyesuaian')->result_array();
    }

    // Get Detail Penyesuaian
    public function getDataDetail($Id)
    {
        $this->db->select('A.Id, A.No_Adjust, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Satuan, A.Catatan');
        $this->db->from('ta_rinc_penyesuaian A');
        $this->db->JOIN('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT JOIN');
        $this->db->where('A.No_Adjust', $Id);

        return $this->db->get()->result_array();
    }


    // Get Edit Detail Penyesuaian
    public function getEditDetail($Id)
    {
        $this->db->select('A.Id, A.No_Adjust, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Satuan, A.Catatan');
        $this->db->from('ta_rinc_penyesuaian A');
        $this->db->JOIN('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT JOIN');
        $this->db->where('A.Id', $Id);

        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_penyesuaian', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_penyesuaian', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_penyesuaian', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_penyesuaian', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('No_Adjust', $Id);
        $query = $this->db->delete('ta_penyesuaian');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteDetail($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ta_rinc_penyesuaian');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
