<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_base extends CI_Model
{
	//Generate Running Number
	public function generateNumber($Table, $Kode)
	{
		$Year = date('Y');
		$Urut = $this->db->get($Table)->num_rows();
		$Generate = str_pad(($Urut + 1), 3, '0', STR_PAD_LEFT);
		$Number = $Generate . '/' . $Kode . '/' . $Year;

		return $Number;
	}

	public function generateRetur($Table, $Kode, $Source)
	{
		$Year = date('Y');
		$Urut = $this->db->where('Source', $Source)->get($Table)->num_rows();
		$Generate = str_pad(($Urut + 1), 3, '0', STR_PAD_LEFT);
		$Number = $Generate . '/' . $Kode . '/' . $Year;

		return $Number;
	}

	// Get Data
	public function getData($tbl, $select)
	{
		$this->tb->select($select);

		return $this->db->get($tbl)->result_array();
	}

	// Get Data with Condition 
	public function getDataWhere($tbl, $select, $where)
	{
		$this->tb->select($select);
		$this->db->where($where);

		return $this->db->get($tbl)->result_array();
	}

	// Save Data
	public function saveData($tbl, $data)
	{
		$query  = $this->db->insert($tbl, $data);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	// Edit Data
	public function editData($tbl, $data, $where)
	{
		$query = $this->db->update($tbl, $data, $where);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	// Delete Data
	public function deleteData($tbl, $where)
	{
		$this->db->where($where);
		$query = $this->db->delete($tbl);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	public function saveBatch($table, $data)
	{
		$query = $this->db->insert_batch($table, $data);
		if ($query === false) {
			return false;
		} else {
			return true;
		}
	}
}
