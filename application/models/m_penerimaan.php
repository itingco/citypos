<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_penerimaan extends CI_Model
{
    //Get All Data
    public function getData($id_gerai)
    {
        // $this->db->from('ta_penerimaan A');
        // $this->db->join('ref_supplier B', 'A.Id_Supplier = B.Id_Supplier', 'LEFT');
		// $this->db->where('id_gerai', $id_gerai);
        // return $this->db->get()->result_array();


		$this->db->select('A.*, B.Nama');
        $this->db->from('ta_penerimaan A');
        $this->db->join('ref_supplier B', 'A.Id_Supplier = B.Id_Supplier', 'LEFT');
		$this->db->where('id_gerai', $id_gerai);
		$this->db->order_by("A.Tgl_Terima", "DESC");
        return $this->db->get()->result_array();
    }

    public function getDataDetail($Id)
    {
        $this->db->select('A.Id, B.Barcode, A.Kd_Produk, B.Nama, A.Qty, A.Harga_Beli, A.Discount, A.Jml_Harga, A.Catatan');
        $this->db->from('ta_rinc_penerimaan A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id_penerimaan', $Id);
        return $this->db->get()->result_array();
    }

    public function getEditDetail($Id)
    {
        $this->db->select('A.Id, A.Id_Penerimaan, B.Barcode, A.Kd_Produk, B.Nama, A.Qty, A.Harga_Beli, A.Discount, A.Jml_Harga, A.Catatan');
        $this->db->from('ta_rinc_penerimaan A');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->from('ta_penerimaan');
        $this->db->where('Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_penerimaan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Data
    public function saveDetail($data)
    {
        $query  = $this->db->insert('ta_rinc_penerimaan', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_penerimaan', $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Detail
    public function editDetail($where, $data)
    {
        $query = $this->db->update('ta_rinc_penerimaan', $data, $where);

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
        $query = $this->db->delete('ta_penerimaan');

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
        $query = $this->db->delete('ta_rinc_penerimaan');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function cekKode($Kode)
    {
        $this->db->from('ta_penerimaan');
        $this->db->where('No_Terima', $Kode);

        return $this->db->get()->num_rows();
    }

	public function getDataPenerimaan($id_gerai)
    {
        $this->db->from('ta_penerimaan A');
        $this->db->join('tb_warehouse B', 'A.id_warehouse = B.id', 'LEFT');
		$this->db->where('A.id_gerai', $id_gerai);
        return $this->db->get()->result_array();
    }
	public function getPenerimaan()
    {
        $this->db->from('ta_penerimaan A');
        $this->db->join('tb_warehouse B', 'A.id_warehouse = B.id', 'LEFT');
		// $this->db->where('A.id_gerai', $id_gerai);
        return $this->db->get()->result_array();
    }
}
