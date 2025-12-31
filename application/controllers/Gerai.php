<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Gerai extends CI_Controller
{

    public $table      = "tb_gerai";
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_gerai');
    }

    public function index()
    {
        $dataheader['judul']    = 'Data Gerai';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_gerai.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        // $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_gerai', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_gerai->getData();
        echo json_encode($data);
    }

    public function getEditData()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_gerai->getEditData($Id);
        echo json_encode($data);
    }


    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('kd_gerai', 'kd_gerai', 'required');
        $this->form_validation->set_rules('nama_gerai', 'nama_gerai', 'required');
        $this->form_validation->set_rules('alamat', 'alamat', 'required');
		// $this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		// $this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		// $this->form_validation->set_rules('Status', 'Status', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
        
            $data   = [
                'kd_gerai'     => htmlspecialchars($this->input->post('kd_gerai')),
				'kd_customer'     => htmlspecialchars($this->input->post('kd_customer')),
                'nama_gerai'           => htmlspecialchars($this->input->post('nama_gerai')),
                'alamat'        => htmlspecialchars($this->input->post('alamat')),
                'input_by'    => $this->session->userdata['logged_in']['Id_User'],
                'input_at'     => date('Y-m-d H:i:s'),
				'Kota'        => htmlspecialchars($this->input->post('kota')),
				'Provinsi'        => htmlspecialchars($this->input->post('provinsi')),
				'Telp_1'        => htmlspecialchars($this->input->post('telp1')),
				'Telp_2'        => htmlspecialchars($this->input->post('telp2')),
				'Medsos_Ig'        => htmlspecialchars($this->input->post('ig')),
				'Medsos_Yt'        => htmlspecialchars($this->input->post('yt')),
				'Greeting_text'        => htmlspecialchars($this->input->post('greeting')),
				'warehouse'        => htmlspecialchars($this->input->post('warehouse')),
            ];

            $query = $this->m_base->saveData($this->table, $data);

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
		$this->form_validation->set_rules('kd_gerai', 'kd_gerai', 'required');
        $this->form_validation->set_rules('nama_gerai', 'nama_gerai', 'required');
        $this->form_validation->set_rules('alamat', 'alamat', 'required');

       
        $data   = [
            	'kd_gerai'     => htmlspecialchars($this->input->post('kd_gerai')),
				'kd_customer'     => htmlspecialchars($this->input->post('kd_customer')),
                'nama_gerai'           => htmlspecialchars($this->input->post('nama_gerai')),
                'alamat'        => htmlspecialchars($this->input->post('alamat')),
				'Kota'        => htmlspecialchars($this->input->post('kota')),
				'Provinsi'        => htmlspecialchars($this->input->post('provinsi')),
				'Telp_1'        => htmlspecialchars($this->input->post('telp1')),
				'Telp_2'        => htmlspecialchars($this->input->post('telp2')),
				'Medsos_Ig'        => htmlspecialchars($this->input->post('ig')),
				'Medsos_Yt'        => htmlspecialchars($this->input->post('yt')),
				'Greeting_text'        => htmlspecialchars($this->input->post('greeting')),
				'warehouse'        => htmlspecialchars($this->input->post('warehouse')),
           		'update_by'   => $this->session->userdata['logged_in']['Id_User'],
            	'update_at'    => date('Y-m-d H:i:s')
        ];

        $where = ['id_gerai' => $this->input->post('id_gerai')];

        $query = $this->m_base->editData($this->table, $data, $where);

        if ($query == true) {
            $result['Msg']       = 'Save Success';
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
            $where = ['id' => $key];
            $query  = $this->m_base->deleteData($this->table, $where);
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
        $Kode = $this->input->post('Kode');
        $Id = $this->input->post('Id');

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_paket')->row('Kd_Paket');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_bonus_item->cekKode($Kode);
            }
        } else {
            $query = $this->m_bonus_item->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode Paket Sudah Digunakan';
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
        $this->form_validation->set_rules('Kode_Produk', 'Kode_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Id_Parrent'    => htmlspecialchars($this->input->post('Id_Parrent')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kode_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty_2')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_base->saveData($this->table_rinc, $data);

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
        $this->form_validation->set_rules('Kode_Produk', 'Kode_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kode_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty_2')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_base->editData($this->table_rinc, $data, $where);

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
