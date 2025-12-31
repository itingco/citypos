<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function index()
    {
        $dataheader['judul']    = 'Dashboard';
        $dataheader['css']      = '';
        $datafooter['js']       = 's_home.js';
        $dataheader['Data']     = addMenu();

        // Total Transaksi (status = 1)
        $data['TotalTrans'] = $this->db->get_where('ta_transaksi', ['Status' => 1])->num_rows();

        // Total Produk Terjual (sum qty, transaksi status = 1)
        $this->db->select('SUM(B.Qty) AS Total');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_rinc_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'INNER');
        $this->db->where('A.Status', 1);
        $data['TotalProduk'] = $this->db->get()->result();

        // === Total Pengajuan Void (status pending = 0, not deleted) ===
        $this->db->from('ta_transaksi_void_reason');
        $this->db->where('deleted', 0);
        $this->db->where('status', 0); // 0 = Pending, 1 = Approved, 2 = Rejected
        $data['TotalVoid'] = (int) $this->db->count_all_results();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_home', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function ChangePassword()
    {
        $Old_Pass   = $this->input->post('Old-Password');
        $New_Pass   = $this->input->post('New-Password');
        $Id_User    = $this->session->userdata['logged_in']['Id_User'];

        $dataUser = $this->db->get_where('ap_user', ['Id_User' => $Id_User])->row_array();

        if ($dataUser) {
            if (password_verify($Old_Pass, $dataUser['Password'])) {
                $data = [
                    'Password'      => password_hash($New_Pass, PASSWORD_DEFAULT),
                    'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Update'    => date('Y-m-d H:i:s')
                ];
                $where = ['Id_User' => $dataUser['Id_User']];
                $this->db->update('ap_user', $data, $where);

                $result['Status'] = true;
                $result['Msg']    = 'Password Berhasil dirubah';
            } else {
                $result['Status'] = false;
                $result['Msg']    = 'Password Lama Salah !!!';
            }
        } else {
            $result['Status'] = false;
            $result['Msg']    = 'Id User Tidak Ditemukan';
        }

        echo json_encode($result);
    }

    public function getTransaction()
    {
        $start  = $this->input->post('Start');
        $end    = $this->input->post('End');

        $sp     = "[dbo].[Sp_GetTransaction] ?, ? ";
        $params = ['Start' => $start, 'End' => $end];

        $data = $this->db->query($sp, $params)->result_array();
        echo json_encode($data);
    }
}
