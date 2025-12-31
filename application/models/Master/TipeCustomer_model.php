<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TipeCustomer_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ref_tipe')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id', $Id);
        return $this->db->get('ref_tipe')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ref_tipe', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ref_tipe', $data, $where);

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
        $query = $this->db->delete('ref_tipe');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
