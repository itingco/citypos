<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Promo_Khusus extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_pk');
        $this->load->model('m_tbl_produk');
    }

    public function index()
    {
        $dataheader['judul']    = 'Promo Khusus';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_pk.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));


        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_pk', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_pk->getData();
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id     = $this->input->post('Id');
        $data   = $this->m_pk->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Min_Belanja', 'Min_Belanja', 'required');
        $this->form_validation->set_rules('Diskon', 'Diskon', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Min    = str_replace('.', '', $this->input->post('Min_Belanja'));
            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                'Min_Belanja'   => $Min,
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_pk->saveData($data);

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

        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Min_Belanja', 'Min_Belanja', 'required');
        $this->form_validation->set_rules('Diskon', 'Diskon', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                'Min_Belanja'   => htmlspecialchars($this->input->post('Min_Belanja')),
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id')];

            $query = $this->m_pk->editData($where, $data);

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
            $query  = $this->m_pk->deleteId($key);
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


    public function getServerData()
    {
        $list = $this->m_tbl_produk->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $Num_Id = 1;
        foreach ($list as $field) {
            $row = array();
            $row[] = $Num_Id++;
            $row[] = $field->Kd_Produk;
            $row[] = $field->Nama_Produk;
            $row[] = $field->Harga_1;
            $row[] = $field->Harga_2;
            $row[] = $field->Harga_3;
            $row[] = '<a href="#" class="button primary pilih-produk" dataID="' . $field->Kd_Produk . '" dataNama="' . $field->Nama_Produk . '">Pilih</a>';

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->m_tbl_produk->count_all(),
            "recordsFiltered" => $this->m_tbl_produk->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);

        // echo json_encode($data);
    }
}
