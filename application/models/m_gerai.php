<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_gerai extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select("*");
        return $this->db->get('tb_gerai')->result_array();
    }

    public function getEditData($Id)
    {
        $this->db->select("*");
        $this->db->where('id_gerai', $Id);
        return $this->db->get('tb_gerai')->result_array();
    }

    
}
