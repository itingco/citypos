<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PromoBonus_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ta_pb')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id', $Id);
        return $this->db->get('ta_pb')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_pb', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_pb', $data, $where);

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
        $query = $this->db->update('ta_pb', ['Status' => 0]);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_pb');
        $this->db->where('Kd_Paket', $Kode);

        return $this->db->get()->num_rows();
    }
}
