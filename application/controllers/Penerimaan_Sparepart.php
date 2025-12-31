<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penerimaan_Sparepart extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_penerimaan_sparepart');
        $this->load->model('m_tbl_sparepart');
    }

    public function index()
    {
        $dataheader['judul']    = 'Penerimaan Sparepart';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_penerimaan_sparepart.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        // $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Supplier']       = $this->db->get('ref_supplier')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_penerimaan_sparepart', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_penerimaan_sparepart->getData();
        echo json_encode($data);
    }

    public function getDetail($Id)
    {
        $data = $this->m_penerimaan_sparepart->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail($Id)
    {
        $data = $this->m_penerimaan_sparepart->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_penerimaan_sparepart->getEdit($Id);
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

    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('No_Terima', 'No_Terima', 'required');
        $this->form_validation->set_rules('Tgl_Terima', 'Tgl_Terima', 'required');
        $this->form_validation->set_rules('Id_Supplier', 'Id_Supplier', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'No_Terima'     => htmlspecialchars($this->input->post('No_Terima')),
                'Tgl_Terima'    => htmlspecialchars($this->input->post('Tgl_Terima')),
                'Id_Supplier'   => htmlspecialchars($this->input->post('Id_Supplier')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_penerimaan_sparepart->saveData($data);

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
        $this->form_validation->set_rules('No_Terima', 'No_Terima', 'required');
        $this->form_validation->set_rules('Tgl_Terima', 'Tgl_Terima', 'required');
        $this->form_validation->set_rules('Id_Supplier', 'Id_Supplier', 'required');

        $data   = [
            'No_Terima'     => htmlspecialchars($this->input->post('No_Terima')),
            'Tgl_Terima'    => htmlspecialchars($this->input->post('Tgl_Terima')),
            'Id_Supplier'   => htmlspecialchars($this->input->post('Id_Supplier')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_penerimaan_sparepart->editData($where, $data);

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
            $query  = $this->m_penerimaan_sparepart->deleteId($key);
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
            $query  = $this->m_penerimaan_sparepart->deleteDetail($key);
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

        if ($Id != '') {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_penerimaan_sp')->row('No_Terima');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_penerimaan_sparepart->cekKode($Kode);
            }
        } else {
            $query = $this->m_penerimaan_sparepart->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode penerimaan Sudah Digunakan';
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
        $this->form_validation->set_rules('Harga_Beli', 'Harga_Beli', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');
        $this->form_validation->set_rules('Discount', 'Discount', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Harga_Beli = str_replace('.', '', $this->input->post('Harga_Beli'));
            $Discount   = str_replace('.', '', $this->input->post('Discount'));
            $Jml_Harga  = str_replace('.', '', $this->input->post('Jml_Harga'));
            $data   = [
                'Id_Penerimaan' => htmlspecialchars($this->input->post('Id_Penerimaan')),
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Harga_Beli'    => $Harga_Beli,
                'Discount'      => $Discount,
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Jml_Harga'     => $Jml_Harga,
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_penerimaan_sparepart->saveDetail($data);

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
        $this->form_validation->set_rules('Harga_Beli', 'Harga_Beli', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');
        $this->form_validation->set_rules('Discount', 'Discount', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Harga_Beli = str_replace('.', '', $this->input->post('Harga_Beli'));
            $Discount   = str_replace('.', '', $this->input->post('Discount'));
            $Jml_Harga  = str_replace('.', '', $this->input->post('Jml_Harga'));

            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Harga_Beli'    => $Harga_Beli,
                'Discount'      => $Discount,
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Jml_Harga'     => $Jml_Harga,
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_penerimaan_sparepart->editDetail($where, $data);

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

    public function ImportData()
    {
        $this->form_validation->set_rules('Id_Pene', 'Id_Pene', 'required');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';

        if ($this->form_validation->run() == false) {
            $result['Msg']          = 'No Penerimaan Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        } else {
            $this->upload->initialize($config);
            // Cek File
            if (!empty($_FILES['file_rinc']['name'])) {
                // Cek Status Upload File
                if (!$this->upload->do_upload("file_rinc")) {
                    $result['Msg']          = $this->upload->display_errors();
                    $result['MsgUpload']    = '';
                    $result['Status']       = false;
                    echo json_encode($result);
                    die;
                } else {
                    $data_upload = $this->upload->data();

                    $excelreader    = new PHPExcel_Reader_Excel2007();
                    $loadexcel      = $excelreader->load('././file/excel/' . $data_upload['file_name']); // Load file yang telah diupload ke folder excel
                    $sheet          = $loadexcel->getActiveSheet()->toArray(null, true, true, true);

                    $data = array();

                    $numrow = 1;
                    foreach ($sheet as $row) {
                        if ($numrow > 1) {
                            array_push($data, array(
                                'Id_Penerimaan' => $this->input->post('Id_Pene'),
                                'Kd_Produk'     => $row['B'],
                                'Harga_Beli'    => $row['C'],
                                'Discount'      => $row['D'],
                                'Qty'           => $row['E'],
                                'Jml_Harga'     => $row['F'],
                                'Catatan'       => $row['G'],
                                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Input'     => date('Y-m-d H:i:s'),
                                'User_Update'   => null,
                                'Tgl_Update'    => null,
                            ));
                        }
                        $numrow++;
                    }
                    $this->db->insert_batch('ta_rinc_penerimaan_sp', $data);
                    //delete file from server
                    @unlink('././file/excel/' . $data_upload['file_name']);

                    $result['Msg']          = 'Proses Import Success';
                    $result['MsgUpload']    = '';
                    $result['Status']       = true;
                }
            } else {
                $result['Msg']          = 'File Excel Tidak Ditemukan';
                $result['MsgUpload']    = '';
                $result['Status']       = false;
                echo json_encode($result);
                die;
            }
        }

        echo json_encode($result);
    }
}
