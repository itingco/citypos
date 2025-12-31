<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_purchase');
        $this->load->model('m_tbl_produk');
    }

    public function index()
    {
        $dataheader['judul']    = 'Purchase Order (PO)';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_po.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));
        $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_po', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    private function check_file($url)
    {
        $result = get_headers($url);
        return stripos($result[0], "200 OK") ? true : false; //check if $result[0] has 200 OK
    }

    public function getServerData()
    {
        $list = $this->m_tbl_produk->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $Num_Id = 1;
        foreach ($list as $field) {
            $url = ($field->Url_Img) == '' || ($field->Url_Img) == null ? 'no-img.jpg' : $field->Url_Img;
            $no++;
            $Numb = 1;

            $row = array();
            $row[] = $Num_Id++;
            $row[] = $field->Kd_Produk;
            $row[] = $field->Nama_Produk;
            $row[] = $field->Kd_Kategori;
            $row[] = $field->Satuan;
            $row[] = $field->Merek;

            $row[] = '<a href="#" class="button primary pilih-produk" dataID="' . $field->Kd_Produk . '" dataNama="' . $field->Nama_Produk . '" >Pilih</a>';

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

    public function getData()
    {
        $data = $this->m_purchase->getData();
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id     = $this->input->post('No_Po');
        $data   = $this->m_purchase->getRincData($Id);
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id     = $this->input->post('No_Po');
        $data   = $this->m_purchase->getEdit($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id     = $this->input->post('Id');
        $No_Po  = $this->input->post('No_Po');
        $data   = $this->m_purchase->getEditRincData($No_Po, $Id);
        echo json_encode($data);
    }

    public function getProdukPenerimaan()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_purchase->getProdukPenerimaan($No);

        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('No_Po', 'No_Po', 'required');
        $this->form_validation->set_rules('Tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Po'         => htmlspecialchars($this->input->post('No_Po')),
                'Tanggal'       => htmlspecialchars($this->input->post('Tanggal')),
                'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_purchase->saveData($data);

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
        $this->form_validation->set_rules('No_Po', 'No_Po', 'required');
        $this->form_validation->set_rules('Tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

        $data   = [
            'No_Po'         => htmlspecialchars($this->input->post('No_Po')),
            'Tanggal'       => htmlspecialchars($this->input->post('Tanggal')),
            'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_purchase->editData($where, $data);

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
            $query  = $this->m_purchase->deleteId($key);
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
            $query  = $this->m_purchase->deleteDetail($key);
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
        $No_Po   = $this->input->post('No_Po');
        $Id     = $this->input->post('Id'); //Id No Lama

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_po')->row('No_Po');
            if ($No_Po == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_purchase->cekKode($No_Po);
            }
        } else {
            $query = $this->m_purchase->cekKode($No_Po);
        }

        if ($query > 0) {
            $result['Msg']      = 'No Po Sudah Digunakan';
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
        $this->form_validation->set_rules('Qty', 'Qty', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Po'         => htmlspecialchars($this->input->post('Id_Po')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Keterangan'    => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_purchase->saveDetail($data);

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

            $query = $this->m_purchase->editDetail($where, $data);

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
        $Data = $this->m_base->generateNumber('ta_po', 'PO');

        echo json_encode($Data);
    }

    public function PrintKartu()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptKartuPo'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('D_No'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptKrtPo.pdf', '31'); // "Nama File", "Format Report"
    }
}
