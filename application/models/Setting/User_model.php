<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ap_user')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id_User', $Id);
        return $this->db->get('ap_user')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ap_user', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ap_user', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id_User', $Id);
        $query = $this->db->delete('ap_user');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function saveUserAkses($data)
    {
        $query  = $this->db->insert('ap_user_akses', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
