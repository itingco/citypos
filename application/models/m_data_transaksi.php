<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_data_transaksi extends CI_Model
{
    //Get Data
    public function getData($Dari, $Sampai, $Status)
    {
        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, B.Nama AS Nama_Customer, C.Nama_Karyawan, D.Nama_Pembayaran');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
        $this->db->join('ta_karyawan C', 'A.Id_Karyawan = C.Id_Karyawan', 'LEFT');
        $this->db->join('ref_pembayaran D', 'A.Kd_Pembayaran = D.Kd_Pembayaran', 'LEFT');
        $this->db->where('A.Tgl_Transaksi >=', $Dari);
        $this->db->where('A.Tgl_Transaksi <=', $Sampai);
        $this->db->where('A.Status', $Status);

        return $this->db->get()->result_array();
    }

    // Get Rincian
    public function getDataDetail($No_Transaksi)
    {
        // $this->db->select('A.No_Transaksi, A.Kategori, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Satuan, A.Harga');
        // $this->db->from('ta_rinc_transaksi A');
        // $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk');
        // $this->db->where('A.No_Transaksi', $No_Transaksi);
        $this->db->where('No_Transaksi', $No_Transaksi);
        $Data = $this->db->get('ta_rinc_transaksi')->result_array();

        $array = [];
        foreach ($Data as $key) {
            $this->db->select('A.No_Transaksi, A.Kategori, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Satuan, A.Harga');
            $this->db->from('ta_rinc_transaksi A');
            if ($key['Kategori'] == 1)
                $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk');
            else
                $this->db->join('ta_paket B', 'A.Kd_Produk = B.Kd_Paket');
            $this->db->where('A.No_Transaksi', $No_Transaksi);

            $dat = $this->db->get()->result_array();

            array_push($array, $dat[0]);
        }

        return $array;
    }

	public function cekItemNoGetDiscStore($no_transaksi)
	{
		$this->db->select('A.No_Transaksi, A.Kd_Produk, B.not_get_disc_store');
		$this->db->from('ta_rinc_transaksi A');
		$this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk');
		$this->db->where('B.not_get_disc_store', 1);
		$this->db->where('A.No_Transaksi', $no_transaksi);
		$items = $this->db->get()->result_array();

		if (count($items) > 0) {
			return true;
		} else {
			return false;
		}
	}
}
