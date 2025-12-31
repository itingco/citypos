<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_stock extends CI_Model
{

	public function getIdgerai($id_warehouse){
        return $this->db->query("SELECT id_gerai as id_gerai from tb_warehouse  where id = '$id_warehouse'")->row()->id_gerai;
    } 
}
