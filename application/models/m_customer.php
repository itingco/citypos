<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_customer extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id, A.Nama, A.Pekerjaan, A.No_Telp, A.Jk, A.Tgl_Bergabung, A.Status, A.Alamat, A.Kota, A.Keterangan, A.Id_Tipe, A.Nilai_Plafond, B.Nama AS Nama_Tipe');
        $this->db->from('ta_customer A');
        $this->db->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');
        return $this->db->get()->result_array();
    }

	public function getAllCustomer()
	{
		$sql = 'SELECT tc.Id  as Id, tc.Nama as Nama, tc.No_Telp as No_Telp, tc.Alamat as Alamat, tc.Kota as Kota, tc.Tgl_Bergabung as Tgl_Bergabung,  tc.Id_Tipe, ISNULL(SUM(A.totalBelanja), 0) as TotalBelanja, rt.Nama AS Nama_Tipe
		FROM ta_customer tc LEFT JOIN
		(
			SELECT (SUM(trt.Jumlah) - (SUM(trt.Jumlah) * ISNULL(tt.diskon_het, 0)/100)) as totalBelanja, tt.Id_Customer FROM ta_rinc_transaksi trt INNER JOIN 
			ta_transaksi tt on tt.No_Transaksi = trt.No_Transaksi 
			WHERE tt.Status = 1 AND tt.Kd_Pembayaran IS NOT NULL AND Nominal_Bayar IS NOT NULL
			GROUP BY tt.Id_Customer, tt.diskon_het
		) A on A.Id_Customer = tc.Id LEFT JOIN
		ref_tipe rt on rt.Id = tc.Id_Tipe
		GROUP BY tc.Id, tc.Nama, tc.No_Telp, tc.Alamat, tc.Kota, tc.Tgl_Bergabung, tc.Id_Tipe, rt.Nama';
		return $this->db->query($sql)->result_array();
		// return $this->db->row();
	}

    public function getEdit($Id)
    {
        $this->db->select('A.Id, A.Nama, A.Pekerjaan, A.No_Telp, A.Jk, A.Tgl_Bergabung, A.Status, A.Alamat, A.Kota, A.Keterangan, A.Id_Tipe, A.Nilai_Plafond, B.Nama AS Nama_Tipe');
        $this->db->from('ta_customer A');
        $this->db->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');
        $this->db->where('A.Id', $Id);
        return $this->db->get()->result_array();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert('ta_customer', $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Perubahan Data
    public function editData($where, $data)
    {
        $query = $this->db->update('ta_customer', $data, $where);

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
        $query = $this->db->delete('ta_customer');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

	public function getCustomerByPhone($phone)
    {
        $this->db->select('A.Id, A.Nama, A.Pekerjaan, A.No_Telp, A.Jk, A.Tgl_Bergabung, A.Status, A.Alamat, A.Kota, A.Keterangan, A.Id_Tipe, A.Nilai_Plafond, B.Nama AS Nama_Tipe');
        $this->db->from('ta_customer A');
        $this->db->join('ref_tipe B', 'A.Id_Tipe = B.Id', 'LEFT');
        $this->db->where('A.No_Telp', $phone);
        return $this->db->get()->result_array();
    }

	public function getTransaksiByCustomer($customer_id){
		$sql='SELECT tt.No_Transaksi, tt.Tgl_Transaksi, A.totalBelanja as total_belanja FROM ta_transaksi tt LEFT JOIN 
		(
			SELECT (SUM(trt.Jumlah) - (SUM(trt.Jumlah) * ISNULL(tt.diskon_het, 0)/100)) as totalBelanja, tt.No_Transaksi FROM ta_rinc_transaksi trt INNER JOIN 
			ta_transaksi tt on tt.No_Transaksi = trt.No_Transaksi 
			WHERE tt.Status = 1 AND tt.Kd_Pembayaran IS NOT NULL AND Nominal_Bayar IS NOT NULL
			GROUP BY tt.No_Transaksi, tt.diskon_het 
		) A on tt.No_Transaksi = A.No_Transaksi
		WHERE tt.Id_Customer = ' . $customer_id . 'AND A.totalBelanja IS NOT NULL';
		// echo json_encode($sql);
		return $this->db->query($sql)->result_array();
	}
}
