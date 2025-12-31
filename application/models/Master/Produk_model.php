<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Barcode, A.Nama, A.Harga, B.Keterangan AS Kategori, A.Satuan, A.Jenis, 
            A.Keterangan, A.Safety_Stok, A.Diskon, A.Url_Img');
        $this->db->from('ta_produk A');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori', 'LEFT');
        return $this->db->get()->result_array();
    }

    //Get Edit Data
    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Harga_1, A.Harga_2, A.Harga_3, A.Harga_4, A.Harga_5, A.Harga_6, A.Kd_Kategori , B.Keterangan AS Kategori, A.Satuan, A.Jenis, 
            A.Keterangan, A.Safety_Stok, A.Diskon, A.Url_Img, A.Jenis');
        $this->db->from('ta_produk A');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_produk', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_produk', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_produk');
        $this->db->where('Kd_Produk', $Kode);

        return $this->db->get()->num_rows();
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ta_produk');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    //get Url 
    public function getUrl($key)
    {
        $this->db->where('Id', $key);
        return $this->db->get('ta_produk')->row('Url_Img');
    }
}
