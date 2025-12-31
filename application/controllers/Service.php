<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Service extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_service');
        $this->load->model('m_tbl_sparepart');
    }

    public function index()
    {
        $dataheader['judul']    = 'Service';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_service.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        // $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_service', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_service->getData();
        echo json_encode($data);
    }

    public function getServerData()
    {
        $list = $this->m_tbl_sparepart->get_datatables();
        $data = array();
        // $no = $_POST['start'];
        $Numb = 1;
        foreach ($list as $field) {
            // $no++;
            $row = array();
            $row[] = $Numb++;
            $row[] = $field->Kd_Produk;
            $row[] = $field->Nama_Produk;
            $row[] = 'Ready Stok';

            $row[] = '<a href="#" class="button primary pilih-produk" dataID="' . $field->Kd_Produk . '" dataNama="' . $field->Nama_Produk . '">Pilih</a>';


            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->m_tbl_sparepart->count_all(),
            "recordsFiltered" => $this->m_tbl_sparepart->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);

        // echo json_encode($data);
    }

    public function getDetail($Id)
    {
        $data = $this->m_service->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail($Id)
    {
        $data = $this->m_service->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_service->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('Kd_Paket', 'Kd_Paket', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Harga_Jual', 'Harga_Jual', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Harga = str_replace('.', '', $this->input->post('Harga_Jual'));
            $Datetime = $this->input->post('Date') == "" ? null : $this->input->post('Date') . ' ' . $this->input->post('Time');

            $data   = [
                'Kd_Paket'      => htmlspecialchars($this->input->post('Kd_Paket')),
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'Harga_Jual'    => $Harga,
                'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Durasi'        => $Datetime,
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_service->saveData($data);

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
        $this->form_validation->set_rules('Kd_Paket', 'Kd_Paket', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Harga_Jual', 'Harga_Jual', 'required');

        $Harga = str_replace('.', '', $this->input->post('Harga_Jual'));
        $Datetime = $this->input->post('Date') == "" ? null : $this->input->post('Date') . ' ' . $this->input->post('Time');

        $data   = [
            'Kd_Paket'      => htmlspecialchars($this->input->post('Kd_Paket')),
            'Nama'          => htmlspecialchars($this->input->post('Nama')),
            'Harga_Jual'    => $Harga,
            'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'Durasi'        => $Datetime,
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_service->editData($where, $data);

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
            $query  = $this->m_service->deleteId($key);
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
            $query  = $this->m_service->deleteDetail($key);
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
            $KodeAwal = $this->db->get('ta_service')->row('Kd_Paket');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_service->cekKode($Kode);
            }
        } else {
            $query = $this->m_service->cekKode($Kode);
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
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Id_Paket'      => htmlspecialchars($this->input->post('Id_Paket')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Nama'          => htmlspecialchars($this->input->post('Nama_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Satuan'        => htmlspecialchars($this->input->post('Sat')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_service->saveDetail($data);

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
                'Nama'          => htmlspecialchars($this->input->post('Nama_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Satuan'        => htmlspecialchars($this->input->post('Sat')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_service->editDetail($where, $data);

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
