<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_het extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select("*");
        return $this->db->get('ta_promo_het')->result_array();
    }

    public function getEditData($Id)
    {
        $this->db->select("*");
        $this->db->where('id', $Id);
        return $this->db->get('ta_promo_het')->result_array();
    }

    
}
