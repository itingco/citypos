<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tipecustomer extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_tipecustomer');
    }

    public function index()
    {
        $dataheader['judul']    = 'Karyawan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_tipecustomer.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_tipecustomer', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_tipecustomer->getData();
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_tipecustomer->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Keterangan', 'Keterangan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_tipecustomer->saveData($data);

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

        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Keterangan', 'Keterangan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id')];

            $query = $this->m_tipecustomer->editData($where, $data);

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

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_tipecustomer->deleteId($key);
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
