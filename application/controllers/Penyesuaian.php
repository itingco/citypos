<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penyesuaian extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_penyesuaian');
    }

    public function index()
    {
        $dataheader['judul']    = 'Penyesuaian';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_penyesuaian.js'; // 
        // Create Menu
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Produk']         = $this->m_penyesuaian->getProduk(); //Produk yang sudah pernah di Terima

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_penyesuaian', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_penyesuaian->getData();
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id = $this->input->post('Id');

        $data = $this->m_penyesuaian->getDataDetail($Id);
        echo json_encode($data);
    }

    public function Generate()
    {
        $Perusahaan  = $this->db->get('ref_perusahaan')->result_array();
        $Tahun    = date('Y');
        $Bulan    = date('m');

        $this->db->where('YEAR(Tanggal)', $Tahun);
        $this->db->where('MONTH(Tanggal)', $Bulan);
        $all_data = $this->db->get('ta_penyesuaian')->num_rows();
        $data = str_pad(($all_data + 1), 4, '0', STR_PAD_LEFT);
        $Kd_Perusahaan = str_pad(($Perusahaan[0]['Id']), 2, '0', STR_PAD_LEFT);

        $Data_Ke = 'ADJ/' . $Kd_Perusahaan . '/' . date('y') . date('m') . $data;
        echo json_encode($Data_Ke);
    }


    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('No_Adjust', 'No_Adjust', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'No_Adjust'     => htmlspecialchars($this->input->post('No_Adjust')),
                'Tanggal'       => htmlspecialchars($this->input->post('Tgl_Adjust')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_penyesuaian->saveData($data);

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

    // Simpan Edit Data
    public function editData()
    {

        $this->form_validation->set_rules('Id', 'Id', 'required');
        $this->form_validation->set_rules('No_Adjust', 'No_Adjust', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'No_Adjust'     => htmlspecialchars($this->input->post('No_Adjust')),
                'Tanggal'       => htmlspecialchars($this->input->post('Tgl_Adjust')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['No_Adjust' => $this->input->post('Id')];

            $query = $this->m_penyesuaian->editData($where, $data);

            if ($query == true) {
                $result['Msg']       = 'Edit Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Simpan Edit Data
    public function saveDetail()
    {

        $this->form_validation->set_rules('Id_Adjust', 'Id_Adjust', 'required');
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'No_Adjust'     => htmlspecialchars($this->input->post('Id_Adjust')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_penyesuaian->saveDetail($data);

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


    // Simpan Edit Detail
    public function editDetail()
    {

        $this->form_validation->set_rules('Id_2', 'Id_2', 'required');
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_penyesuaian->editDetail($where, $data);

            if ($query == true) {
                $result['Msg']       = 'Edit Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Get Edit
    public function getEdit()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_penyesuaian->getEdit($Id);
        echo json_encode($data);
    }

    // Get Edit
    public function getEditDetail()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_penyesuaian->getEditDetail($Id);
        echo json_encode($data);
    }

    // Delete Data
    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_penyesuaian->deleteId($key);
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

    // Delete Detail
    public function deleteDetail()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_penyesuaian->deleteDetail($key);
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
}
