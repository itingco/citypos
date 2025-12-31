<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bonus_Item extends CI_Controller
{

    public $table      = "ta_bonus_item";
    public $table_rinc = "ta_bonus_item_rinc";
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_bonus_item');
    }

    public function index()
    {
        $dataheader['judul']    = 'Bonus Item';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_bonus_item.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_bonus_item', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_bonus_item->getData();
        echo json_encode($data);
    }

    public function getEditData()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_bonus_item->getEditData($Id);
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_bonus_item->getDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_bonus_item->getEditDetail($Id);
        echo json_encode($data);
    }


    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Min_Belanja', 'Min_Belanja', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Min_Belanja = str_replace('.', '', $this->input->post('Min_Belanja'));

            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Min_Belanja'   => $Min_Belanja,
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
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
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Min_Belanja', 'Min_Belanja', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');

        $Min_Belanja = str_replace('.', '', $this->input->post('Min_Belanja'));
        $data   = [
            'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
            'Min_Belanja'   => $Min_Belanja,
            'Qty'           => htmlspecialchars($this->input->post('Qty')),
            'Status'        => htmlspecialchars($this->input->post('Status')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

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
            $where = ['Id' => $key];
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

    public function deleteDetail()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $where = ['Id' => $key];
            $query  = $this->m_base->deleteData($this->table_rinc, $where);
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
