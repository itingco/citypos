<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Retur_Penerimaan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_retur');
    }

    public function index()
    {
        $dataheader['judul']    = 'Retur Penerimaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_retur_penerimaan.js'; // 
        $dataheader['Data']     = addMenu();
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        $data['Penerimaan']     = $this->db->where('id_gerai', $id_gerai)->get('ta_penerimaan')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));
		$data['warehouse']       = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_retur_penerimaan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $data = $this->m_retur->getData(1, $id_gerai);
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id     = $this->input->post('No_Retur');
        $data   = $this->m_retur->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id     = $this->input->post('No_Retur');
        $data   = $this->m_retur->getEdit($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id     = $this->input->post('Id');
        $data   = $this->m_retur->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getProdukPenerimaan()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_retur->getProdukPenerimaan($No);

        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('No_Retur', 'No_Retur', 'required');
        $this->form_validation->set_rules('Tgl_Retur', 'Tgl_Retur', 'required');
		$this->form_validation->set_rules('warehouse', 'warehouse', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Retur'      => htmlspecialchars($this->input->post('No_Retur')),
                'Source'        => 1, //Retur Penerimaan
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Tgl_Retur'     => htmlspecialchars($this->input->post('Tgl_Retur')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
				'id_gerai' 		=> $this->session->userdata['logged_in']['id_gerai'],
				'id_warehouse'	=> htmlspecialchars($this->input->post('warehouse')),
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_retur->saveData($data);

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
        $this->form_validation->set_rules('No_Retur', 'No_Retur', 'required');
        $this->form_validation->set_rules('Tgl_Retur', 'Tgl_Retur', 'required');

        $data   = [
            'No_Retur'      => htmlspecialchars($this->input->post('No_Retur')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'Tgl_Retur'     => htmlspecialchars($this->input->post('Tgl_Retur')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id'), 'Source' => 1];

        $query = $this->m_retur->editData($where, $data);

        if ($query == true) {
            $result['Msg']       = 'Save Change Success';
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
            $cek_isi = $this->db->where('No_Retur', $key)->get('ta_rinc_retur')->result_array();
            $Leng = count($cek_isi);

            if ($Leng > 0) {
                $result['Msg']      = 'No Retur Sudah Di isi.';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query  = $this->m_retur->deleteId($key);
            }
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

    public function deleteDetail()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_retur->deleteDetail($key);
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
        $No_Retur   = $this->input->post('No_Retur');
        $Id     = $this->input->post('Id');

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_retur')->row('No_Retur');
            if ($No_Retur == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_retur->cekKode($No_Retur);
            }
        } else {
            $query = $this->m_retur->cekKode($No_Retur);
        }

        if ($query > 0) {
            $result['Msg']      = 'No Retur Sudah Digunakan';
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
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('No_Ref', 'No_Ref', 'required');
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Qty_Hapus = $this->input->post('Qty');

            $Stok = $this->db->where(['Kd_Produk' => $this->input->post('Kd_Produk')])->get('Tbl_Stok()')->result();
            $Sisa_Stok = $Stok[0]->Sisa_Stok;

            $Hasil_Stok = $Sisa_Stok - $Qty_Hapus;


            if ($Hasil_Stok < 0) {
                $result['Msg']      = 'Sisa Stok Tidak Mencukupi.';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $data   = [
                    'No_Retur'      => htmlspecialchars($this->input->post('Id_Retur')),
                    'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                    'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                    'Qty'           => htmlspecialchars($this->input->post('Qty')),
                    'Keterangan'    => htmlspecialchars($this->input->post('Catatan')),
                    'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Input'     => date('Y-m-d H:i:s')
                ];
                $query = $this->m_retur->saveDetail($data);
            }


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
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Keterangan'    => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_retur->editDetail($where, $data);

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

    public function GenerateNumber()
    {
        $Data = $this->m_base->generateRetur('ta_retur', 'Retur-Penerimaan', 1);

        echo json_encode($Data);
    }
}
