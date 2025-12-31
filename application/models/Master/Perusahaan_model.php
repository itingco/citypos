<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan_model extends CI_Model
{
//	table
	protected $table = 'ref_perusahaan';

	/**
	 * @return mixed
	 */
	public function get(){
		$data =$this->db->limit(1)
				->from($this->table)
				->get()
				->result_array();
		return $data;
	}
	public function detail(){}
	public function create($post){

	}
	public function	update(){}
	public function softDelete(){}
	public function delete(){}

}
