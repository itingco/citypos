<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Toko_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ref_toko')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id_Toko', $Id);
        return $this->db->get('ref_toko')->result_array();
    }
}
