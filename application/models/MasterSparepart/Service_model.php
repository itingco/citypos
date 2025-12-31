<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Service_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->from('ta_service');
        return $this->db->get()->result_array();
    }

    public function getDataDetail($Id)
    {
        $this->db->from('ta_rinc_service');
        $this->db->where('Id_Paket', $Id);
        return $this->db->get()->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->from('ta_rinc_service');
        $this->db->where('Id', $Id);
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->from('ta_service');
        $this->db->where('Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_service', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_service', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_service', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_service', $data, $where);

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
        $query = $this->db->delete('ta_service');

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
        $query = $this->db->delete('ta_rinc_service');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_service');
        $this->db->where('Kd_Paket', $Kode);

        return $this->db->get()->num_rows();
    }
}
