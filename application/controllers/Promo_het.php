<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Promo_het extends CI_Controller
{

    public $table      = "ta_promo_het";

    function __construct()
    {
        parent::__construct();
        $this->load->model('m_het');
    }

    public function index()
    {
        $dataheader['judul']    = 'Promo HET';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_het.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_promo_het', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_het->getData();
        echo json_encode($data);
    }

    public function getEditData()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_het->getEditData($Id);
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

        $this->form_validation->set_rules('min_belanja', 'min_belanja', 'required');
		$this->form_validation->set_rules('max_belanja', 'max_belanja', 'required');
        $this->form_validation->set_rules('disc', 'disc', 'required');
        // $this->form_validation->set_rules('Keterangan', 'Keterangan', 'required');
		

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $min_belanja = str_replace('.', '', $this->input->post('min_belanja'));
			$max_belanja = str_replace('.', '', $this->input->post('max_belanja'));

            $data   = [
            
                'min_belanja'   	=> $min_belanja,
				'max_belanja'   	=> $max_belanja,
                'discount'           => htmlspecialchars($this->input->post('disc')),
                'status'        => htmlspecialchars($this->input->post('Status')),
				'keterangan'     => htmlspecialchars($this->input->post('Keterangan')),
                'user_input'    => $this->session->userdata['logged_in']['Id_User'],
                'tgl_input'     => date('Y-m-d H:i:s')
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
		$this->form_validation->set_rules('min_belanja', 'min_belanja', 'required');
        $this->form_validation->set_rules('disc', 'disc', 'required');

		$min_belanja = str_replace('.', '', $this->input->post('min_belanja'));
		$max_belanja = str_replace('.', '', $this->input->post('max_belanja'));

		$data   = [
		
			'min_belanja'   	=> $min_belanja,
			'max_belanja'   	=> $max_belanja,
			'discount'           => htmlspecialchars($this->input->post('disc')),
			'status'        => htmlspecialchars($this->input->post('Status')),
			'keterangan'     => htmlspecialchars($this->input->post('Keterangan')),
			'user_update'    => $this->session->userdata['logged_in']['Id_User'],
			'tgl_update'     => date('Y-m-d H:i:s')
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
  

    // Simpan Perubahan Data
   

   
}
