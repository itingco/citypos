<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelunasan_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        return $this->db->get('ta_pelunasan')->result_array();
    }

    public function getDataDetail($Id)
    {
        $this->db->select('A.Id, A.Id_Pelunasan, A.No_Terima, B.Nama_Pembayaran, A.Kode_Bank, A.No_Ref, A.Nilai_Lunas, A.Catatan');
        $this->db->from('ta_rinc_pelunasan A');
        $this->db->join('ref_pembayaran B', 'A.Cara_Pelunasan = B.Kd_Pembayaran', 'LEFT');
        $this->db->where('A.Id_Pelunasan', $Id);
        return $this->db->get()->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->select('A.Id, A.Id_Pelunasan, A.No_Terima, A.Cara_Pelunasan, A.Kode_Bank, A.No_Ref, A.Nilai_Lunas, A.Catatan');
        $this->db->from('ta_rinc_pelunasan A');
        $this->db->join('ref_bank B', 'A.Kode_Bank = B.Kode_Bank', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->from('ta_pelunasan');
        $this->db->where('Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_pelunasan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_pelunasan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_pelunasan', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_pelunasan', $data, $where);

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
        $query = $this->db->delete('ta_pelunasan');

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
        $query = $this->db->delete('ta_rinc_pelunasan');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_pelunasan');
        $this->db->where('No_Lunas', $Kode);

        return $this->db->get()->num_rows();
    }


    public function getPenerimaan()
    {
        // $this->db->select('A.Id, A.No_Terima, A.Keterangan, SUM(B.Jml_Harga) AS Nilai_Terima');
        // $this->db->from('ta_penerimaan A');
        // $this->db->join('ta_rinc_penerimaan B', 'A.Id = B.Id_Penerimaan', 'LEFT');
        // $this->db->group_by('A.Id, A.No_Terima, A.Keterangan');
        // return $this->db->get()->result_array();

        $arr = $this->db->get('ta_penerimaan')->result();
        $array = [];
        foreach ($arr as $value) {

            $this->db->select('Id_Penerimaan, SUM(Jml_Harga) AS Nilai_Terima');
            $this->db->from('ta_rinc_penerimaan');
            $this->db->group_by('Id_Penerimaan');
            $this->db->where('Id_Penerimaan', $value->Id);
            $Nilai_Terima = $this->db->get()->result();

            $this->db->select('No_Terima, SUM(Nilai_Lunas) AS Nilai_Lunas');
            $this->db->from('ta_rinc_pelunasan');
            $this->db->group_by('No_Terima');
            $this->db->where('No_Terima', $value->No_Terima);
            $Nilai_Lunas = $this->db->get()->result();
            // var_dump($Nilai_Lunas[0]->Nilai_Lunas);
            // die;

            $Ni_Terima = ($Nilai_Terima) != NULL ? $Nilai_Terima[0]->Nilai_Terima : 0;
            $Ni_Lunas = ($Nilai_Lunas) != NULL ? $Nilai_Lunas[0]->Nilai_Lunas : 0;

            $Sisa = $Ni_Terima - $Ni_Lunas;

            $Data = [
                'Id_Penerimaan'     => $value->Id,
                'No_Terima'         => $value->No_Terima,
                'Nilai_Terima'      => $Ni_Terima,
                'Keterangan'        => $value->Keterangan,
                'Nilai_Lunas'       => $Ni_Lunas,
                'Sisa'              => $Sisa
            ];

            if ($Sisa > 0)
                array_push($array, $Data);
        }

        return $array;
    }
}
