<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_model extends CI_Model
{

    //Get Data
    public function getData()
    {
        $this->db->select('A.Id, A.No_Po, A.Id_Karyawan, B.Nama_Karyawan, A.Tanggal');
        $this->db->join('ta_karyawan B', 'A.Id_Karyawan = B.Id_Karyawan', 'LEFT');
        return $this->db->get('ta_po A')->result_array();
    }

    public function getRincData($No_Po)
    {
        $this->db->select('A.Id, A.No_Po, A.Kd_Produk, C.Nama AS Nama_Produk, A.Qty, A.Keterangan');
        $this->db->join('ta_po B', 'A.No_Po = B.No_Po', 'LEFT');
        $this->db->join('ta_produk C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT');
        $this->db->where('B.No_Po', $No_Po);
        return $this->db->get('ta_rinc_po A')->result_array();
    }

    public function getEditRincData($No_Po, $Id)
    {
        $this->db->select('A.Id, A.No_Po, A.Kd_Produk, C.Nama AS Nama_Produk, A.Qty, A.Keterangan');
        $this->db->join('ta_po B', 'A.No_Po = B.No_Po', 'LEFT');
        $this->db->join('ta_produk C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT');
        $this->db->where('A.No_Po', $No_Po);
        $this->db->where('A.Id', $Id);
        return $this->db->get('ta_rinc_po A')->result_array();
    }

    public function getEdit($No_Po)
    {
        $this->db->select('A.Id, A.No_Po, A.Id_Karyawan, B.Nama_Karyawan, A.Tanggal');
        $this->db->join('ta_karyawan B', 'A.Id_Karyawan = B.Id_Karyawan', 'LEFT');
        $this->db->where('A.No_Po', $No_Po);
        return $this->db->get('ta_po A')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_po', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_po', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_po', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_po', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($No_Po)
    {
        $this->db->where('No_Po', $No_Po);
        $query = $this->db->delete('ta_po');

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
        $query = $this->db->delete('ta_rinc_po');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_po');
        $this->db->where('No_Po', $Kode);

        return $this->db->get()->num_rows();
    }
}
