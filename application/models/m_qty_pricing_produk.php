<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_qty_pricing_produk extends CI_Model
{
    public function getData()
    {
        $this->db->select('A.kd_produk, B.Nama as nama_produk');
        $this->db->from('ta_produk_qty_pricing A');
        $this->db->join('ta_produk B', 'A.kd_produk = B.Kd_Produk', 'left');
        $this->db->where('A.deleted', 0);
        $this->db->group_by('A.kd_produk, B.Nama');
        $this->db->order_by('A.kd_produk', 'ASC');

        return $this->db->get()->result_array();
    }

    public function getLevelHargaByKode($kode_produk)
	{
		$this->db->select('
			A.min_qty, 
			A.max_qty, 
			A.price_level,
			B.Harga_6 AS Harga_HET,
			B.Harga_HED,
			B.Harga_HEN
		');
		$this->db->from('ta_produk_qty_pricing A');
		$this->db->join('ta_produk B', 'A.kd_produk = B.Kd_Produk', 'left');
		$this->db->where('A.kd_produk', $kode_produk);
		$this->db->where('A.deleted', 0);
		$this->db->order_by('A.min_qty', 'ASC');

		return $this->db->get()->result_array();
	}

}
