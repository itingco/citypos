<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategoriproduk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_refkategoriproduk');
    }

    public function index()
    {
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_refkategoriproduk.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_refkategoriproduk', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_refkategoriproduk->getData();
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_refkategoriproduk->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Kd_Kategori', 'Kd_Kategori', 'required');
        $this->form_validation->set_rules('Keterangan', 'Keterangan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_refkategoriproduk->saveData($data);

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
        $this->form_validation->set_rules('Kd_Kategori', 'Kd_Kategori', 'required');
        $this->form_validation->set_rules('Keterangan', 'Keterangan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id')];

            $query = $this->m_refkategoriproduk->editData($where, $data);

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
            $query  = $this->m_refkategoriproduk->deleteId($key);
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


    public function cekKode($Kode, $Id = null)
    {
        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ref_kategori_produk')->row('Kd_Kategori');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_refkategoriproduk->cekKode($Kode);
            }
        } else {
            $query = $this->m_refkategoriproduk->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode Kategori Sudah Digunakan';
            $result['Status']   = true;
        } else {
            $result['Msg']      = '';
            $result['Status']   = false;
        }

        echo json_encode($result);
    }
}
