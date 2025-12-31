<?php
defined('BASEPATH') or exit('No direct script access allowed');

class PenerimaanService_model extends CI_Model
{
    //Get Data
    public function getData()
    {
        $this->db->from('ta_penerimaan_service');
        return $this->db->get()->result_array();
    }
}
