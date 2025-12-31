<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_refperusahaan extends CI_Model
{
    //Get All Data
    public function getData($id_gerai)
    {
        $this->db->limit(1);
        $this->db->from('tb_gerai');
		$this->db->where('id_gerai', $id_gerai);
        return $this->db->get()->result_array();
    }

    //Get Edit Data
    public function getDataEdit($Id)
    {
        $this->db->from('ref_perusahaan');
        $this->db->where('Id', $Id);
        return $this->db->get()->result();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ref_perusahaan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('tb_gerai', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }
}
