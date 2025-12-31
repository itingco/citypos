<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Base_model extends CI_Model
{
	//Generate Running Number
	public function generateNumberPenerimaan($Table, $Kode, $Toko)
	{
		$Year = date('Y');
		$Urut = $this->db->get($Table)->num_rows();
		$Generate = str_pad(($Urut + 1), 3, '0', STR_PAD_LEFT);
		$Number = $Generate . '/' . $Kode . '/' . $Toko . '/' . $Year;

		return $Number;
	}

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
		$this->db->select($select);

		return $this->db->get($tbl)->result_array();
	}

	// Get Data with Condition
	public function getWhere($tbl, $select, $where, $order = null)
	{
		$this->db->select($select);
		$this->db->where($where);
		$order;

		return $this->db->get($tbl)->result_array();
	}

	// Save Data
	public function saveData($Table, $Data)
	{
		$query  = $this->db->insert($Table, $Data);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	// Save Edit Data
	public function editData($Table, $Where, $Data)
	{
		$query = $this->db->update($Table, $Data, $Where);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	// Delete Data
	public function deleteItem($Table, $Where)
	{
		$this->db->where($Where);
		$query = $this->db->delete($Table);

		if (!$query) {
			return false;
		} else {
			return true;
		}
	}
}
