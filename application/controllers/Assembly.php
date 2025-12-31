<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Assembly extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_assembly');
        $this->load->model('m_tbl_produk');
        $this->load->model('m_tbl_sparepart');
    }

    public function index()
    {
        $dataheader['judul']    = 'Assembly';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_assembly.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));
        $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_assembly', $data);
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

    public function getServerDataSP()
    {
        $list = $this->m_tbl_sparepart->get_datatables();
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
            $row[] = '';

            $row[] = '<a href="#" class="button primary pilih-produk-Sp" dataID="' . $field->Kd_Produk . '" dataNama="' . $field->Nama_Produk . '" >Pilih</a>';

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

    public function getData()
    {
        $data = $this->m_assembly->getData();
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id_Assembly     = $this->input->post('Id');
        $data   = $this->m_assembly->getRincData($Id_Assembly);
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id     = $this->input->post('Id');
        $data   = $this->m_assembly->getEdit($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id     = $this->input->post('Id');
        $Id_Assembly  = $this->input->post('Id_Assembly');
        $data   = $this->m_assembly->getEditRincData($Id_Assembly, $Id);
        echo json_encode($data);
    }

    public function getProdukPenerimaan()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_assembly->getProdukPenerimaan($No);

        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('Qty_Produk', 'Qty_Produk', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Produk'         => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'       => htmlspecialchars($this->input->post('Qty_Produk')),
                'Tanggal'       => htmlspecialchars($this->input->post('Tanggal')),
                'Keterangan'   => htmlspecialchars($this->input->post('Keterangan')),
                'Status'   => htmlspecialchars($this->input->post('Status')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_assembly->saveData($data);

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
        $this->form_validation->set_rules('Tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('Qty_Produk', 'Qty_Produk', 'required');

        $data   = [
            'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
            'Qty'           => htmlspecialchars($this->input->post('Qty_Produk')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'Status'        => htmlspecialchars($this->input->post('Status')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_assembly->editData($where, $data);

        if ($query == true) {
            $result['Msg']       = 'Save Change Success';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($result);
    }

    public function Un_Assembly()
    {

        $Id = $this->input->post('Id');
        $Kode_Produk = $this->input->post('Kode_Produk');

        $data = $this->db->where(['Id_Assembly' => $Id])->get('ta_rinc_assembly')->result_array();
        $hasil_cek = [];
        foreach ($data as $key) {
            $Kode_Produk = $key['Kd_Sparepart'];

            $value = $this->db->where(['Kd_Produk' => $Kode_Produk])->get('Tbl_Stok_Sp()')->result();

            $QtyHapus = $key['Qty'];
            $QtyTersedia = $value[0]->Sisa_Stok;

            $SisaQty = $QtyTersedia - $QtyHapus;



            if ($SisaQty < 0) {
                $arr = [
                    'Kd_Produk' => $Kode_Produk,
                    'Sisa_Qty'  => $SisaQty
                ];

                array_push($hasil_cek, $arr);
            }
        }

        if (count($hasil_cek) > 0) {
            $result['Msg']       = 'Gagal. Sisa Stok Tidak Mencukupi.';
            $result['Status']    = false;
        } else {
            $array   = [
                'Status'        => 2,
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];
            $where2 = ['Id_Assembly' => $Id];
            $where = ['Id' => $Id];

            // Ubah Status Detail
            $query = $this->m_assembly->editDetail($where2, $array);

            // Ubah Status Assembly
            $exec = $this->m_assembly->editData($where, $array);

            $result['Msg']       = 'Un Assembly Success';
            $result['Status']    = true;
        }

        echo json_encode($result);
    }

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_assembly->deleteId($key);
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
            $arr = explode(";", $key);

            $query  = $this->m_assembly->deleteDetail($arr[0], $arr[1]);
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
                $query = $this->m_assembly->cekKode($No_Po);
            }
        } else {
            $query = $this->m_assembly->cekKode($No_Po);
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
        $this->form_validation->set_rules('Kd_Sparepart', 'Kd_Sparepart', 'required');
        $this->form_validation->set_rules('Qty_Sp', 'Qty_Sp', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Id_Assembly'   => htmlspecialchars($this->input->post('Id_Assembly')),
                'Kd_Sparepart'  => htmlspecialchars($this->input->post('Kd_Sparepart')),
                'Qty'           => htmlspecialchars($this->input->post('Qty_Sp')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'Status'        => htmlspecialchars($this->input->post('Status_Sp')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_assembly->saveDetail($data);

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
        $this->form_validation->set_rules('Kd_Sparepart', 'Kd_Sparepart', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Kd_Sparepart'  => htmlspecialchars($this->input->post('Kd_Sparepart')),
                'Qty'           => htmlspecialchars($this->input->post('Qty_Sp')),
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'Status'        => htmlspecialchars($this->input->post('Status_Sp')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_assembly->editDetail($where, $data);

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
}
