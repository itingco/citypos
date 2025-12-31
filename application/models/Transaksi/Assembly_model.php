<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Assembly_model extends CI_Model
{

    //Get Data
    public function getData()
    {
        $this->db->select('A.Id, A.Kd_Produk, B.Nama AS Nama_Produk, A.Qty, A.Tanggal, A.Keterangan, A.Status');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        return $this->db->get('ta_assembly A')->result_array();
    }

    public function getRincData($Id_Assembly)
    {
        $this->db->select('A.Id, A.Id_Assembly, A.Kd_Sparepart, C.Nama AS Nama_Produk, A.Qty, A.Catatan, A.Status');
        $this->db->join('ta_assembly B', 'A.Id_Assembly = B.Id', 'LEFT');
        $this->db->join('ta_sparepart C', 'A.Kd_Sparepart = C.Kd_Produk', 'LEFT');
        $this->db->where('A.Id_Assembly', $Id_Assembly);
        return $this->db->get('ta_rinc_assembly A')->result_array();
    }

    public function getEditRincData($Id_Assembly, $Id)
    {
        $this->db->select('A.Id, A.Id_Assembly, A.Kd_Sparepart, C.Nama AS Nama_Produk, A.Qty, A.Catatan, A.Status');
        $this->db->join('ta_assembly B', 'A.Id_Assembly = B.Id', 'LEFT');
        $this->db->join('ta_sparepart C', 'A.Kd_Sparepart = C.Kd_Produk', 'LEFT');
        $this->db->where('A.Id_Assembly', $Id_Assembly);
        return $this->db->get('ta_rinc_assembly A')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Kd_Produk, B.Nama AS Nama_Produk, A.Tanggal, A.Qty, A.Keterangan, A.Tanggal');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get('ta_assembly A')->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_assembly', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_assembly', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_assembly', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_assembly', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where('Id', $Id);
        $query = $this->db->delete('ta_assembly');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteDetail($Id_Assembly, $Id)
    {
        $this->db->where('Id', $Id);
        $this->db->where('Id_Assembly', $Id_Assembly);
        $query = $this->db->delete('ta_rinc_assembly');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_assembly');
        $this->db->where('No_Po', $Kode);

        return $this->db->get()->num_rows();
    }
}
