<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pos_model extends CI_Model
{
    //Get All Data
    public function getData($Status)
    {
        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, B.Nama AS Nama_Customer, C.Nama_Karyawan, A.No_Order');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
        $this->db->join('ta_karyawan C', 'A.Id_Karyawan = C.Id_Karyawan', 'LEFT');
        if ($Status != '') {
            $this->db->where('A.Status', $Status);
        }
        return $this->db->get()->result_array();
    }

    //Get All Order
    public function getOrder()
    {
        $this->db->select('A.Id, A.No_Order, A.Tgl_Order, A.Order_Time, A.Status, A.Id_Customer, B.Nama AS Nama_Customer');
        $this->db->from('ta_order A');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
        return $this->db->get()->result_array();
    }

    //Get Promo Khusus
    public function getPromoKhusus($Kd_Produk)
    {
        $this->db->from('ta_pk');
        $this->db->where('Kd_Produk', $Kd_Produk);
        return $this->db->get()->result_array();
    }

    //Get All Data
    public function getProduk($key)
    {
        // $this->db->select('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan, SUM(B.Qty) AS Stock_Penerimaan, SUM(C.Qty) AS Stock_Keluar');
        // $this->db->from('ta_produk A');
        // $this->db->join('ta_rinc_penerimaan B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT OUTER');
        // $this->db->join('ta_rinc_transaksi C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT OUTER');
        // $this->db->group_by('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan');

        if ($key == 1) {
            return $this->db->query('[dbo].[ApiStok]')->result_array();
        } else if ($key == 2) {
            return $this->db->get('ta_paket')->result_array();
        }
    }

    // Get Search Data 
    public function getPromoData($Harga)
    {
        $sp = "[dbo].[SearchApiStok] ? ";
        $params = array(
            'Harga' => $Harga
        );
        return $this->db->query($sp, $params)->result_array();
    }

    public function getRincOrder($No)
    {
        // $this->db->select('A.Id, A.Kd_Produk, A.Nama_Produk, A.Qty, A.Kategori, A.Catatan, B.Harga, B.Url_Img');
        // $this->db->from('ta_rinc_order A');
        // $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        // $this->db->where('A.No_Order', $No);
        $this->db->select('A.Id, A.Kd_Produk, A.Nama_Produk, A.Qty, A.Kategori, A.Catatan, ISNULL(SUM(C.Qty), 0) AS Stok_Masuk, ISNULL(SUM(D.Qty), 0) AS Stok_Keluar, B.Harga, B.Harga_1, B.Harga_2, B.Harga_3, B.Url_Img');
        $this->db->from('ta_rinc_order A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->join('ta_rinc_penerimaan C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT');
        $this->db->join('ta_rinc_transaksi D', 'A.Kd_Produk = D.Kd_Produk', 'LEFT');
        $this->db->join('ta_transaksi E', 'D.No_Transaksi = E.No_Transaksi AND E.Status=1', 'LEFT OUTER');
        $this->db->where('A.No_Order', $No);
        $this->db->group_by('A.Id, A.Kd_Produk, A.Nama_Produk, A.Qty, A.Kategori, A.Catatan, B.Harga, B.Harga_1, B.Harga_2, B.Harga_3, B.Url_Img');
        return $this->db->get()->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->select('A.Id, A.No_Transaksi, A.Kd_Produk, B.Nama, A.Qty, B.Harga AS Harga_Produk, A.Satuan, A.Ppn, A.Tax_Service, A.Harga, A.Discount, A.Jumlah, A.Catatan');
        $this->db->from('ta_rinc_transaksi A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->from('ta_transaksi');
        $this->db->where('No_Transaksi', $Id);
        return $this->db->get()->result_array();
    }

    public function getDataCetak($Id)
    {
        $this->db->select('A.No_Transaksi, A.Kd_Pembayaran, C.Nama_Pembayaran, A.Tgl_Jthtempo, SUM(B.Jumlah) AS Total, A.Kode_Bank, A.No_Ref, A.Nominal_Bayar');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_rinc_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
        $this->db->join('ref_pembayaran C', 'A.Kd_Pembayaran = C.Kd_Pembayaran', 'LEFT');
        $this->db->where('A.No_Transaksi', $Id);
        $this->db->group_by('A.No_Transaksi, A.Kd_Pembayaran, C.Nama_Pembayaran, A.Tgl_Jthtempo, A.Kode_Bank, A.No_Ref, A.Nominal_Bayar');
        return $this->db->get()->result_array();
    }


    // Get Promo Item
    public function getPromoItem()
    {
        $this->db->select('A.Kd_Kategori, B.Keterangan, A.Keterangan AS KeteranganPromo, A.Min_Belanja, A.Diskon, A.Status');
        $this->db->from('ta_pb A');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori', 'INNER');
        $this->db->where('A.Id', 1);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_transaksi', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_transaksi', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $this->db->update('ta_transaksi', $data, $where);
        return $this->db->affected_rows();
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_transaksi', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function canceldata($Id)
    {
        $where = ['No_Transaksi' => $Id];
        $data = ['Status' => 0];
        $query = $this->db->update('ta_transaksi', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteRinc($Kd_Produk, $Id)
    {
        $this->db->where('Id', $Id);
        $this->db->where('Kd_Produk', $Kd_Produk);
        $query = $this->db->delete('ta_rinc_transaksi');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_transaksi');
        $this->db->where('No_Terima', $Kode);

        return $this->db->get()->num_rows();
    }

	/**
	 * delete all rincian transaksi by no transaksi
	 * @param $noTransaksi
	 * @return bool
	 */
	public function deleteRincByNoTransaksi($noTransaksi)
	{
		$query = $this->db->where('No_Transaksi', $noTransaksi)
			->delete('ta_rinc_transaksi');

		if($query){
			return true;
		}else{
			return false;
		}
	}
}
