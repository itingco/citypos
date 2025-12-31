<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Karyawan_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ta_karyawan')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id_Karyawan', $Id);
        return $this->db->get('ta_karyawan')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_karyawan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_karyawan', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id_Karyawan', $Id);
        $query = $this->db->delete('ta_karyawan');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
