<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id, A.Nama, A.Pekerjaan, A.No_Telp, A.Jk, A.Tgl_Bergabung, A.Status, A.Alamat, A.Kota, A.Keterangan, A.Id_Tipe, A.Nilai_Plafond, B.Nama AS Nama_Tipe');
        $this->db->from('ta_customer A');
        $this->db->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Nama, A.Pekerjaan, A.No_Telp, A.Jk, A.Tgl_Bergabung, A.Status, A.Alamat, A.Kota, A.Keterangan, A.Id_Tipe, A.Nilai_Plafond, B.Nama AS Nama_Tipe');
        $this->db->from('ta_customer A');
        $this->db->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_customer', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_customer', $data, $where);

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
        $query = $this->db->delete('ta_customer');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
