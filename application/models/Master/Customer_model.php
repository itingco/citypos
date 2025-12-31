<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer_model extends CI_Model
{
	protected $table = 'ta_customer';
	protected $id = 'Id';

//	join table
	protected $tableTipe = 'ref_tipe';

	public function get(){}
	public function detail(){}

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
	public function customerJoinTipe($id = null){
		$relations = $this->db
						->select([
							'A.Id',
							'A.Nama',
							'A.Pekerjaan',
							'A.No_Telp',
							'A.Jk',
							'A.Tgl_Bergabung',
							'A.Status',
							'A.Alamat',
							'A.Kota',
							'A.Keterangan',
							'A.Id_Tipe',
							'A.Nilai_Plafond',
							'B.Nama AS Nama_Tipe'
						])->from('ta_customer A')
						->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');

		if(isset($id)){
			$relations = $relations->where('A.Id', $id);
		}

		$relations = $relations->get()->result_array();
		return $relations;
	}
}
