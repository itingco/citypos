<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_retur extends CI_Model
{

    // Get Prodouk Penerimaan
    public function getProdukPenerimaan($No)
    {
        $this->db->select('B.No_Terima, A.Kd_Produk, C.Nama AS Nama_Produk');
        $this->db->from('ta_rinc_penerimaan A');
        $this->db->join('ta_penerimaan B', 'A.Id_Penerimaan = B.Id', 'LEFT');
        $this->db->join('ta_produk C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT');
        $this->db->group_by('B.No_Terima, A.Kd_Produk, C.Nama');
        $this->db->where('B.No_Terima', $No);
        return $this->db->get()->result_array();
    }

    // Get Prodouk Penerimaan
    public function getProdukTransaksi($No)
    {
        // $this->db->select('B.No_Transaksi, A.Kd_Produk, C.Nama AS Nama_Produk');
        // $this->db->from('ta_rinc_transaksi A');
        // $this->db->join('ta_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
        // $this->db->join('ta_produk C', 'A.Kd_Produk = C.Kd_Produk', 'LEFT');
        // $this->db->group_by('B.No_Transaksi, A.Kd_Produk, C.Nama');
        // $this->db->where('B.No_Transaksi', $No);

        $this->db->where('No_Transaksi', $No);
        $Transaksi = $this->db->get('ta_rinc_transaksi')->result_array();

        $transaksi_array = [];

        for ($i = 0; $i < count($Transaksi); $i++) {
            $Kategori = $Transaksi[$i]['Kategori'];

            if ($Kategori == 1) {
                $this->db->select('A.No_Transaksi, A.Kd_Produk, B.Nama AS Nama_Produk');
                $this->db->from('ta_rinc_transaksi A');
                $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
                $this->db->group_by('A.No_Transaksi, A.Kd_Produk, B.Nama');
                $this->db->where('A.No_Transaksi', $Transaksi[$i]['No_Transaksi']);
                $this->db->where('A.Id', $Transaksi[$i]['Id']);
                $result = $this->db->get()->result_array();

                foreach ($result as $key) {
                    array_push($transaksi_array, $key);
                }
            } else if ($Kategori == 2) {
                $this->db->select('A.No_Transaksi, A.Kd_Produk, B.Nama AS Nama_Produk');
                $this->db->from('ta_rinc_transaksi A');
                $this->db->join('ta_paket B', 'A.Kd_Produk = B.Kd_Paket', 'LEFT');
                $this->db->group_by('A.No_Transaksi, A.Kd_Produk, B.Nama');
                $this->db->where('A.No_Transaksi', $Transaksi[$i]['No_Transaksi']);
                $this->db->where('A.Id', $Transaksi[$i]['Id']);
                $result = $this->db->get()->result_array();

                foreach ($result as $key) {
                    array_push($transaksi_array, $key);
                }
            }
        }
        return $transaksi_array;
    }

    //Get All Data
    public function getData($Source, $id_gerai)
    {
        $this->db->from('ta_retur');
        $this->db->where('Source', $Source);
		$this->db->where('id_gerai', $id_gerai);
        return $this->db->get()->result_array();
    }

    public function getDataDetail($No_Retur)
    {
        $this->db->select('A.Id, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Keterangan, A.No_Ref');
        $this->db->from('ta_rinc_retur A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('No_Retur', $No_Retur);
        return $this->db->get()->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->select('A.Id, A.No_Retur, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Keterangan, A.No_Ref');
        $this->db->from('ta_rinc_retur A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    public function getEdit($No_Retur)
    {
        $this->db->from('ta_retur');
        $this->db->where('No_Retur', $No_Retur);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_retur', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_retur', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_retur', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_retur', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($No_Retur)
    {
        $this->db->where('No_Retur', $No_Retur);
        $query = $this->db->delete('ta_retur');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteDetail($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ta_rinc_retur');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_retur');
        $this->db->where('No_Retur', $Kode);

        return $this->db->get()->num_rows();
    }
}
