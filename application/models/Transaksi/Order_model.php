<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{
    //Get All Data
    public function getData($Status)
    {
        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, B.Nama AS Nama_Customer, C.Nama_Karyawan, A.No_Order');
        $this->db->from('ta_order A');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
        $this->db->join('ta_karyawan C', 'A.Id_Karyawan = C.Id_Karyawan', 'LEFT');
        if ($Status != '') {
            $this->db->where('A.Status', $Status);
        }
        return $this->db->get()->result_array();
    }

    //Get All Data
    public function getProduk($key)
    {
        // $this->db->select('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan, SUM(B.Qty) AS Stock_Penerimaan, SUM(C.Qty) AS Stock_Keluar');
        // $this->db->from('ta_produk A');
        // $this->db->join('ta_rinc_penerimaan B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT OUTER');
        // $this->db->join('ta_rinc_order C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT OUTER');
        // $this->db->group_by('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan');

        return $this->db->query('[dbo].[ApiStokKosong]')->result_array();
    }


    public function getDataCetak($Id)
    {
        $this->db->select('A.No_Transaksi, A.Kd_Pembayaran, C.Nama_Pembayaran, A.Tgl_Jthtempo, SUM(B.Jumlah) AS Total, A.Kode_Bank, A.No_Ref, A.Nominal_Bayar');
        $this->db->from('ta_order A');
        $this->db->join('ta_rinc_order B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
        $this->db->join('ref_pembayaran C', 'A.Kd_Pembayaran = C.Kd_Pembayaran', 'LEFT');
        $this->db->where('A.No_Transaksi', $Id);
        $this->db->group_by('A.No_Transaksi, A.Kd_Pembayaran, C.Nama_Pembayaran, A.Tgl_Jthtempo, A.Kode_Bank, A.No_Ref, A.Nominal_Bayar');
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_order', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_order', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Pembatalan Data Sales Order
    public function canceldata($Id)
    {
        $where = ['No_Order' => $Id];
        $data = ['Status' => 0];
        $query = $this->db->update('ta_order', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_order');
        $this->db->where('No_Terima', $Kode);

        return $this->db->get()->num_rows();
    }
}
