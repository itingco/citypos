<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bank_model extends CI_Model
{
	protected $table = 'ref_bank';
	protected $id = 'Id';

//	join table
//	protected $tableTipe = 'ref_tipe';

	/**
	 * @return mixed
	 */
	public function get(){
		$data = $this->db
			->get($this->table)
			->result_array();

		return $data;
	}

	/**
	 * @param $id
	 * @return mixed
	 */
	public function detail($id){
		$data = $this->db
				->where($this->id, $id)
				->get($this->table)
				->result_array();

		return $data;
	}

	/**
	 * @param $post
	 * @return bool
	 */
	public function create($post){
		$data = $this->db->insert($this->table, $post);
		$row = $this->db->affected_rows();

		if($row <= 0 ){
			return false;
		}
		return true;
	}

	/**
	 * @param $post
	 * @param $id
	 * @return bool
	 */
	public function update($post, $id){
		$data = $this->db
			->where($this->id, $id)
			->update($this->table, $post);
		$row = $this->db->affected_rows();

		if($row <= 0){
			return false;
		}
		return true;
	}

	public function softDelete(){}

	/**
	 * @param $id
	 * @return bool
	 */
	public function delete($id){
		$data = $this->db
			->where($this->id, $id)
			->delete($this->table);
		$row = $this->db->affected_rows();

		if($row <= 0){
			return false;
		}
		return true;
	}

	//relasi

}
