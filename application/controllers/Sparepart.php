<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sparepart extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_sparepart');
        $this->load->model('m_tbl_sparepart');
    }

    public function index()
    {
        $dataheader['judul']    = 'Master Data Sparepart';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_sparepart.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();
        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_sparepart', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_sparepart->getData();
        echo json_encode($data);
    }

    public function getServerData()
    {
        $list = $this->m_tbl_sparepart->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $field) {
            $url = ($field->Url_Img) == '' || ($field->Url_Img) == null ? 'no-img.jpg' : $field->Url_Img;
            $no++;
            $row = array();
            $row[] = '<td class="text-center"><input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' . $field->Id . '"></td>';
            $row[] = $field->Nama_Produk;
            $row[] = $field->Keterangan;

            $Numb = 1;
            $arr_H = explode(';', $field->Harga);
            $output_h = "";
            for ($h = 0; $h < count($arr_H); $h++) {

                if ($arr_H[$h] != 0) {
                    $output_h .= '<p>Harga ' . $Numb++ . ' : Rp. ' . number_format($arr_H[$h], 2, '.', ',') . '</p>';
                }
                // $output_h .= '<p>Harga ' . $Numb++ . ' : ' . $arr_H[$h] . '</p>';
            }
            $out_h = $output_h == "" ? '<p>Belum Ada Harga</p>' : $output_h;
            $row[] = '<button class="button m-1" data-role="popover" data-popover-text="' . $out_h . '" data-popover-trigger="focus" data-popover-hide="0"> Cek Harga</button>';

            $row[] = $field->Kd_Kategori;
            $row[] = $field->Satuan;
            $row[] = $field->Jenis;
            $row[] = $field->Safety_Stok;
            $row[] = $field->Diskon;
            $row[] = '<td><img class="img-tumb" src="file/images/produk/' . $url . '" alt=""></td>';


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

    public function getEdit($Id)
    {
        $data = $this->m_sparepart->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Kd_Kategori', 'Kd_Kategori', 'required');
        $this->form_validation->set_rules('Satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('Safety_Stok', 'Safety_Stok', 'required');

        $this->form_validation->set_message('is_unique', 'The Barcode is already taken');
        $this->form_validation->set_rules('Barcode', 'Barcode', 'trim|is_unique[ta_produk.Barcode]');

        // $Harga = implode(';', $this->input->post('Harga'));
        $Harga = [];

        foreach ($this->input->post('Harga') as $key) {
            $H = str_replace('.', '', $key);
            array_push($Harga, $H);
        }

        $AllHarga = implode(';', $Harga);

        $config['upload_path']      = '././file/images/produk/';
        $config['allowed_types']    = 'jpg|png';
        $config['max_size']         = 1000;
        $config['encrypt_name']     = true;

        if ($this->form_validation->run() == false) {
            $Message = preg_split('/\r\n|\n|\r/', validation_errors());
            $result['Msg']          = $Message[0];
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        } else {
            $this->upload->initialize($config);
            if (!empty($_FILES['Img_Url']['name'])) {
                $this->upload->do_upload("Img_Url");
                $dataimage  = array('upload_data' => $this->upload->data());
                $imagename  = $dataimage['upload_data']['file_name'];

                //Compress Resize Image
                $config['source_image'] = '././file/images/produk/' . $imagename;
                $config['width'] = 300;
                $config['height'] = 300;
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = [
                    'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                    'Barcode'       => htmlspecialchars($this->input->post('Barcode')),
                    'Nama'          => htmlspecialchars($this->input->post('Nama')),
                    'Harga'         => $AllHarga,
                    'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                    'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                    'Jenis'         => htmlspecialchars($this->input->post('Jenis')),
                    'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                    'Safety_Stok'   => htmlspecialchars($this->input->post('Safety_Stok')),
                    'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                    'Up_Selling'    => htmlspecialchars($this->input->post('Up_Selling')),
                    'Cross_Selling' => htmlspecialchars($this->input->post('Cross_Selling')),
                    'Url_Img'       => $imagename,
                    'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Input'     => date('Y-m-d H:i:s')
                ];
            } else {
                $data = [
                    'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                    'Barcode'       => htmlspecialchars($this->input->post('Barcode')),
                    'Nama'          => htmlspecialchars($this->input->post('Nama')),
                    'Harga'         => $AllHarga,
                    'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                    'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                    'Jenis'         => htmlspecialchars($this->input->post('Jenis')),
                    'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                    'Safety_Stok'   => htmlspecialchars($this->input->post('Safety_Stok')),
                    'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                    'Up_Selling'    => htmlspecialchars($this->input->post('Up_Selling')),
                    'Cross_Selling' => htmlspecialchars($this->input->post('Cross_Selling')),
                    'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Input'     => date('Y-m-d H:i:s')
                ];
            }

            $query = $this->m_sparepart->saveData($data);

            if ($query == true) {
                $result['Msg']       = 'Data Berhasil Disimpan . . .';
                $result['MsgUpload'] = $this->upload->display_errors();
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['MsgUpload'] = $this->upload->display_errors();
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editData()
    {
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('Kd_Kategori', 'Kd_Kategori', 'required');
        $this->form_validation->set_rules('Satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('Safety_Stok', 'Safety_Stok', 'required');

        $original_Barcode = $this->input->post('Original_Barcode');

        if ($this->input->post('Barcode') != $original_Barcode) {
            $is_uniq = '|is_unique[ta_produk.Barcode]';
        } else {
            $is_uniq = '';
        }

        $this->form_validation->set_message('is_unique', 'The Barcode is already taken');
        $this->form_validation->set_rules('Barcode', 'Barcode', 'trim' . $is_uniq);


        // $Harga = implode(';', $this->input->post('Harga'));
        $Harga = [];

        foreach ($this->input->post('Harga') as $key) {
            $H = str_replace('.', '', $key);
            array_push($Harga, $H);
        }

        $AllHarga = implode(';', $Harga);

        $config['upload_path']      = '././file/images/produk/';
        $config['allowed_types']    = 'jpg|png';
        $config['max_size']         = 5000;
        $config['encrypt_name']     = true;

        if ($this->form_validation->run() == false) {
            $Message = preg_split('/\r\n|\n|\r/', validation_errors());
            $result['Msg']          = $Message[0];
            // $result['Msg']          = 'Lengkapi Data';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        } else {
            $this->upload->initialize($config);
            if (!empty($_FILES['Img_Url']['name'])) {
                if (!$this->upload->do_upload("Img_Url")) {
                    $result['Msg']          = $this->upload->display_errors();
                    $result['MsgUpload']    = '';
                    $result['Status']       = false;
                    echo json_encode($result);
                    die;
                } else {
                    $dataimage  = array('upload_data' => $this->upload->data());
                    $imagename  = $dataimage['upload_data']['file_name'];

                    // Remove Old Img
                    $Url    = $this->m_sparepart->getUrl($this->input->post('Id'));
                    @unlink('././file/images/produk/' . $Url);

                    //Compress Resize Image
                    $config['source_image'] = '././file/images/produk/' . $imagename;
                    $config['width'] = 300;
                    $config['height'] = 300;
                    $this->load->library('image_lib', $config);
                    $this->image_lib->resize();

                    $data = [
                        'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                        'Barcode'       => htmlspecialchars($this->input->post('Barcode')),
                        'Nama'          => htmlspecialchars($this->input->post('Nama')),
                        'Harga'         => $AllHarga,
                        'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                        'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                        'Jenis'         => htmlspecialchars($this->input->post('Jenis')),
                        'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                        'Safety_Stok'   => htmlspecialchars($this->input->post('Safety_Stok')),
                        'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                        'Up_Selling'    => htmlspecialchars($this->input->post('Up_Selling')),
                        'Cross_Selling' => htmlspecialchars($this->input->post('Cross_Selling')),
                        'Url_Img'       => $imagename,
                        'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                        'Tgl_Update'    => date('Y-m-d H:i:s')
                    ];
                }
            } else {
                $data = [
                    'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                    'Barcode'       => htmlspecialchars($this->input->post('Barcode')),
                    'Nama'          => htmlspecialchars($this->input->post('Nama')),
                    'Harga'         => $AllHarga,
                    'Kd_Kategori'   => htmlspecialchars($this->input->post('Kd_Kategori')),
                    'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                    'Jenis'         => htmlspecialchars($this->input->post('Jenis')),
                    'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                    'Safety_Stok'   => htmlspecialchars($this->input->post('Safety_Stok')),
                    'Diskon'        => htmlspecialchars($this->input->post('Diskon')),
                    'Up_Selling'    => htmlspecialchars($this->input->post('Up_Selling')),
                    'Cross_Selling' => htmlspecialchars($this->input->post('Cross_Selling')),
                    'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Update'    => date('Y-m-d H:i:s')
                ];
            }
            $where = ['Id' => $this->input->post('Id')];
            $query = $this->m_sparepart->editData($where, $data);

            if ($query == true) {
                $result['Msg']       = 'Data Berhasil Diubah . . .';
                $result['MsgUpload'] = $this->upload->display_errors();
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['MsgUpload'] = $this->upload->display_errors();
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            // Remove Old Img

            $Url    = $this->m_sparepart->getUrl($key);
            @unlink('././file/images/produk/' . $Url);

            $query  = $this->m_sparepart->deleteId($key);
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
        $Id = $this->input->post('Id');
        $Kode = $this->input->post('Kode');

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_sparepart')->row('Kd_Produk');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_sparepart->cekKode($Kode);
            }
        } else {
            $query = $this->m_sparepart->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode Kategori Sudah Digunakan';
            $result['Status']   = true;
        } else {
            $result['Msg']      = '';
            $result['Status']   = false;
        }

        echo json_encode($result);
    }


    public function cetakBarcode()
    {
        $Data['Barcode'] = ['code' => '123456789'];

        $this->load->library('pdf');

        $this->pdf->setPaper('letter', 'landscape');
        $this->pdf->filename = "laporan.pdf";
        $this->pdf->generate('l_barcode', $Data);


        // $Id = 'AAC1401';
        // $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
        // echo $generator->getBarcode($Id, $generator::TYPE_CODE_128);
    }

    public function ImportData()
    {

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_sparepart']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_sparepart")) {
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

                // Collect array  
                for ($i = 2; $i <= count($sheet); $i++) {
                    array_push($data, array(
                        'Kd_Produk'     => $sheet[$i]['A'],
                        'Barcode'       => $sheet[$i]['C'],
                        'Nama'          => $sheet[$i]['D'],
                        'Harga'         => (string) $sheet[$i]['E'] . ';' . $sheet[$i]['F'] . ';' . $sheet[$i]['G'] . ';' . $sheet[$i]['H'] . ';' . $sheet[$i]['I'] . ';' . $sheet[$i]['J'] . ';' . $sheet[$i]['K'],
                        'Kd_Kategori'   => $sheet[$i]['L'],
                        'Merek'         => $sheet[$i]['M'],
                        'Tipe'          => $sheet[$i]['N'],
                        'Satuan'        => $sheet[$i]['O'],
                        'Jenis'         => $sheet[$i]['P'],
                        'Keterangan'    => $sheet[$i]['Q'],
                        'Safety_Stok'   => $sheet[$i]['R'],
                        'Diskon'        => $sheet[$i]['S'],
                        'Up_Selling'    => $sheet[$i]['T'],
                        'Cross_Selling' => $sheet[$i]['U'],
                        'Url_Img'       => $sheet[$i]['V'],
                        'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                        'Tgl_Input'     => date('Y-m-d H:i:s'),
                        'User_Update'   => null,
                        'Tgl_Update'    => null,
                    ));
                };

                // Insert Batch Per 1000 Item Produk
                for ($x = 0; $x <= count($data); $x += 1000) {
                    $arr = array_slice($data, $x, 1000);

                    $this->db->insert_batch('ta_sparepart', $arr);
                }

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
        }

        echo json_encode($result);
    }
}
