<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Karyawan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_karyawan');
    }

    public function index()
    {
        $dataheader['judul']    = 'Karyawan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_karyawan.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_karyawan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_karyawan->getData();
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_karyawan->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Nama_Karyawan', 'Nama_Karyawan', 'required');
        $this->form_validation->set_rules('No_Hp_1', 'No_Hp_1', 'required');
        $this->form_validation->set_rules('Jk', 'Jk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Nama_Karyawan' => htmlspecialchars($this->input->post('Nama_Karyawan')),
                'Alamat'        => htmlspecialchars($this->input->post('Alamat')),
                'No_Hp_1'       => htmlspecialchars($this->input->post('No_Hp_1')),
                'No_Hp_2'       => htmlspecialchars($this->input->post('No_Hp_2')),
                'Jk'            => htmlspecialchars($this->input->post('Jk')),
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_karyawan->saveData($data);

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

        $this->form_validation->set_rules('Nama_Karyawan', 'Nama_Karyawan', 'required');
        $this->form_validation->set_rules('No_Hp_1', 'No_Hp_1', 'required');
        $this->form_validation->set_rules('Jk', 'Jk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Nama_Karyawan' => htmlspecialchars($this->input->post('Nama_Karyawan')),
                'Alamat'        => htmlspecialchars($this->input->post('Alamat')),
                'No_Hp_1'       => htmlspecialchars($this->input->post('No_Hp_1')),
                'No_Hp_2'       => htmlspecialchars($this->input->post('No_Hp_2')),
                'Jk'            => htmlspecialchars($this->input->post('Jk')),
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id_Karyawan' => $this->input->post('Id_Karyawan')];

            $query = $this->m_karyawan->editData($where, $data);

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
            $query  = $this->m_karyawan->deleteId($key);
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
