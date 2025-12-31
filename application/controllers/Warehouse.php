<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Warehouse extends CI_Controller
{

    public $table      = "tb_warehouse";
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_warehouse');
    }

    public function index()
    {
        $dataheader['judul']    = 'Data Warehouse';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_warehouse.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        // $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));
		$data['gerai']       = $this->db->get('tb_gerai')->result_array();
		

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_warehouse', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_warehouse->getData();
        echo json_encode($data);
    }

    public function getEditData()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_warehouse->getEditData($Id);
        echo json_encode($data);
    }


    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('gerai', 'gerai', 'required');
        $this->form_validation->set_rules('nama_warehouse', 'nama_warehouse', 'required');
        // $this->form_validation->set_rules('kategori', 'kategori', 'required');
		// $this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		// $this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		// $this->form_validation->set_rules('Status', 'Status', 'required');
		$nama_warehouse = htmlspecialchars($this->input->post('nama_warehouse'));

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

			$cekNamawarehouse = $this->db->get_where('tb_warehouse', ['nama_warehouse' => $nama_warehouse])->row_array();
			if($cekNamawarehouse){
				$result['Msg']       = 'Nama Warehouse sudah digunakan';
				$result['Status']    = false;
			}else{
				$data   = [
					'id_gerai'     => htmlspecialchars($this->input->post('gerai')),
					'nama_warehouse'     => htmlspecialchars($this->input->post('nama_warehouse')),
					'disc'           => htmlspecialchars($this->input->post('diskon')),
					// 'kategori'        => htmlspecialchars($this->input->post('kategori')),
					'iby'    => $this->session->userdata['logged_in']['Id_User'],
					'tgl_input'     => date('Y-m-d H:i:s'),
					'status' 	=> 1,
					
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
            
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editData()
    {
		$this->form_validation->set_rules('gerai', 'gerai', 'required');
        $this->form_validation->set_rules('nama_warehouse', 'nama_warehouse', 'required');
        // $this->form_validation->set_rules('kategori', 'kategori', 'required');

       
        $data   = [
            	'id_gerai'     		=> htmlspecialchars($this->input->post('id_gerai')),
				'nama_warehouse'    => htmlspecialchars($this->input->post('nama_warehouse')),
                'disc'          	=> htmlspecialchars($this->input->post('diskon')),
                // 'kategori'      	=> htmlspecialchars($this->input->post('kategori')),
           		'uby'   			=> $this->session->userdata['logged_in']['Id_User'],
            	'tgl_edit'    		=> date('Y-m-d H:i:s')
        ];

        $where = ['id' => $this->input->post('id_warehouse')];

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
