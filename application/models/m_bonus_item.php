<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_bonus_item extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select("A.Id, A.Kd_Produk, B.Nama AS Nama_Produk, A.Min_Belanja, A.Qty, A.Status");
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'INNER');
        return $this->db->get('ta_bonus_item A')->result_array();
    }

    public function getEditData($Id)
    {
        $this->db->select("A.Id, A.Kd_Produk, B.Nama AS Nama_Produk, A.Min_Belanja, A.Qty, A.Status");
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'INNER');
        $this->db->where('A.Id', $Id);
        return $this->db->get('ta_bonus_item A')->result_array();
    }

    public function getDetail($Id)
    {
        $this->db->select("A.Id, A.Id_Parrent, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty");
        $this->db->join("ta_produk B", "A.Kd_Produk = B.Kd_Produk", "INNER");
        $this->db->where('A.Id_Parrent', $Id);
        return $this->db->get("ta_bonus_item_rinc A")->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->select("A.Id, A.Id_Parrent, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty");
        $this->db->join("ta_produk B", "A.Kd_Produk = B.Kd_Produk", "INNER");
        $this->db->where('A.Id', $Id);
        return $this->db->get("ta_bonus_item_rinc A")->result_array();
    }
}
