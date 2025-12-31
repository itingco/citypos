<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_refperusahaan');
    }

    public function index()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_refperusahaan.js'; // 
        $dataheader['Data']     = addMenu();
        $data['num_data']       = $this->db->where('id_gerai', $id_gerai)->get('tb_gerai')->num_rows();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_refperusahaan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $data = $this->m_refperusahaan->getData($id_gerai);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $ppn = str_replace('.', '', $this->input->post('Ppn'));
        $tax = str_replace('.', '', $this->input->post('Tax_Service'));

        $data   = [
            'nama_gerai'          => htmlspecialchars($this->input->post('Nama')),
            'alamat'        => htmlspecialchars($this->input->post('Alamat')),
            'Kota'          => htmlspecialchars($this->input->post('Kota')),
            'Provinsi'      => htmlspecialchars($this->input->post('Provinsi')),
            'Telp_1'        => htmlspecialchars($this->input->post('Telp_1')),
            'Telp_2'        => htmlspecialchars($this->input->post('Telp_2')),
            'Medsos_Ig'     => htmlspecialchars($this->input->post('Medsos_Ig')),
            'Medsos_Yt'     => htmlspecialchars($this->input->post('Medsos_Yt')),
            'Npwp'          => htmlspecialchars($this->input->post('Npwp')),
            'Call_Center'   => htmlspecialchars($this->input->post('Call_Center')),
            'Greeting_text' => ($this->input->post('Greeting')),
            'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Input'     => date('Y-m-d H:i:s')
        ];

        $query = $this->m_refperusahaan->saveData($data);

        if ($query == true) {
            $result['Msg']       = 'Save Success';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($data);
    }

    // Simpan Perubahan Data
    public function editData()
    {
        $ppn = str_replace('.', '', $this->input->post('Ppn'));
        $tax = str_replace('.', '', $this->input->post('Tax_Service'));

        $data   = [
            // 'id_gerai'            => htmlspecialchars($this->input->post('Id')),
            'nama_gerai'          => htmlspecialchars($this->input->post('Nama')),
            'alamat'        => htmlspecialchars($this->input->post('Alamat')),
            'Kota'          => htmlspecialchars($this->input->post('Kota')),
            'Provinsi'      => htmlspecialchars($this->input->post('Provinsi')),
            'Telp_1'        => htmlspecialchars($this->input->post('Telp_1')),
            'Telp_2'        => htmlspecialchars($this->input->post('Telp_2')),
            'Medsos_Ig'     => htmlspecialchars($this->input->post('Medsos_Ig')),
            'Medsos_Yt'     => htmlspecialchars($this->input->post('Medsos_Yt')),
            'Npwp'          => htmlspecialchars($this->input->post('Npwp')),
            'Call_Center'   => htmlspecialchars($this->input->post('Call_Center')),
            'Greeting_text' => ($this->input->post('Greeting')),
            'update_by'   => $this->session->userdata['logged_in']['Id_User'],
            'update_at'    => date('Y-m-d H:i:s')
        ];

        $where = ['id_gerai' => $this->input->post('Id')];

        $query = $this->m_refperusahaan->editData($where, $data);

        if ($query == true) {
            $result['Msg']       = 'Save Success';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($result);
    }
}
