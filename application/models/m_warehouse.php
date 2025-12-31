<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_warehouse extends CI_Model
{
    //Get All Data
    public function getData()
    {
        // $this->db->select("*");
        // return $this->db->get('tb_warehouse')->result_array();
			$this->db->select('A.*, B.nama_gerai, B.kd_gerai');
			$this->db->from('tb_warehouse A');
			$this->db->join('tb_gerai B', 'A.id_gerai = B.id_gerai');
			return $this->db->get()->result_array();
		
    }

    public function getEditData($Id)
    {
        $this->db->select("A.*, B.nama_gerai");
		$this->db->from('tb_warehouse A');
		$this->db->join('tb_gerai B', 'A.id_gerai = B.id_gerai');
		$this->db->where('A.id', $Id);
        return $this->db->get()->result_array();
    }

    
}
