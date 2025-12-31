<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_open_closing_saldo extends CI_Model
{
    //Get All Data
    public function getData()
	{
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];

		$this->db->select('A.id, A.tgl_transaksi, A.saldo_awal, A.saldo_akhir, A.status');
		$this->db->from('tbl_open_closing_kas A');
		$this->db->where('A.deleted', 0);
		// $this->db->where('A.id_gerai', $id_gerai); // Filter berdasarkan gerai dari session
		$this->db->order_by('A.tgl_transaksi', 'DESC');

		return $this->db->get()->result_array();
	}

	public function getEditData($Id)
    {
        $this->db->select("A.*");
		$this->db->from('tbl_open_closing_kas A');
		$this->db->where('A.id', $Id);
        return $this->db->get()->result_array();
    }
}
