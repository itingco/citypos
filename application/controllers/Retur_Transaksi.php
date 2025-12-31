<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Retur_Transaksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_retur');
    }

    public function index()
    {
        $dataheader['judul']    = 'Retur Transaksi';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_retur_transaksi.js'; // 
        $dataheader['Data']     = addMenu();
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        $data['Transaksi']      = $this->db->where('id_gerai', $id_gerai)->where('status', 1)->get('ta_transaksi')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_retur_transaksi', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $data = $this->m_retur->getData(2, $id_gerai);
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id     = $this->input->post('No_Retur');
        $data   = $this->m_retur->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id     = $this->input->post('No_Retur');
        $data   = $this->m_retur->getEdit($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id     = $this->input->post('Id');
        $data   = $this->m_retur->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getProdukTransaksi()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_retur->getProdukTransaksi($No);

        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('No_Retur', 'No_Retur', 'required');
        $this->form_validation->set_rules('Tgl_Retur', 'Tgl_Retur', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Retur'      => htmlspecialchars($this->input->post('No_Retur')),
                'Source'        => 2, //Retur Transaksi
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Tgl_Retur'     => htmlspecialchars($this->input->post('Tgl_Retur')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
				'id_gerai' 		=> $this->session->userdata['logged_in']['id_gerai'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_retur->saveData($data);

            if ($query == true) {
                $result['Msg']       = 'Save Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editData()
    {
        $this->form_validation->set_rules('No_Retur', 'No_Retur', 'required');
        $this->form_validation->set_rules('Tgl_Retur', 'Tgl_Retur', 'required');

        $data   = [
            'No_Retur'      => htmlspecialchars($this->input->post('No_Retur')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'Tgl_Retur'     => htmlspecialchars($this->input->post('Tgl_Retur')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id'), 'Source' => 2];

        $query = $this->m_retur->editData($where, $data);

        if ($query == true) {
            $result['Msg']       = 'Save Change Success';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($result);
    }

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_retur->deleteId($key);
        }

        if ($query == true) {
            $result['Msg']      = 'Data Berhasil Di Hapus . . .';
            $result['Status']   = true;
        } else {
            $result['Msg']      = $this->db->error()['message'];
            $result['Status']   = false;
        }

        echo json_encode($result);
    }

    public function deleteDetail()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_retur->deleteDetail($key);
        }

        if ($query == true) {
            $result['Msg']      = 'Data Berhasil Di Hapus . . .';
            $result['Status']   = true;
        } else {
            $result['Msg']      = $this->db->error()['message'];
            $result['Status']   = false;
        }

        echo json_encode($result);
    }

    public function cekKode()
    {
        $No_Retur   = $this->input->post('No_Retur');
        $Id         = $this->input->post('Id');

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_retur')->row('No_Retur');
            if ($No_Retur == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_retur->cekKode($No_Retur);
            }
        } else {
            $query = $this->m_retur->cekKode($No_Retur);
        }

        if ($query > 0) {
            $result['Msg']      = 'No Retur Sudah Digunakan';
            $result['Status']   = true;
        } else {
            $result['Msg']      = '';
            $result['Status']   = false;
        }

        echo json_encode($result);
    }

    // Simpan Detail
    public function saveDetail()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('No_Ref', 'No_Ref', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Retur'      => htmlspecialchars($this->input->post('Id_Retur')),
                'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Keterangan'    => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_retur->saveDetail($data);

            if ($query == true) {
                $result['Msg']       = 'Save Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editDetail()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Keterangan'    => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_retur->editDetail($where, $data);

            if ($query == true) {
                $result['Msg']       = 'Save Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }
}
