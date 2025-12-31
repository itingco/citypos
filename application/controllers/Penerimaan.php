<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penerimaan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_penerimaan');
    }

    public function index()
    {
		$this->session->userdata['logged_in']['id_gerai'];
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_penerimaan.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();

        // $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Supplier']       = $this->db->get('ref_supplier')->result_array();
		$data['warehouse']       = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_penerimaan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $data = $this->m_penerimaan->getData($id_gerai);
        echo json_encode($data);
    }

    public function getDetail($Id)
    {
        $data = $this->m_penerimaan->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail($Id)
    {
        $data = $this->m_penerimaan->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_penerimaan->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('No_Terima', 'No_Terima', 'required');
        $this->form_validation->set_rules('Tgl_Terima', 'Tgl_Terima', 'required');
        $this->form_validation->set_rules('Id_Supplier', 'Id_Supplier', 'required');
		$this->form_validation->set_rules('warehouse', 'warehouse', 'required');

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
				'id_gerai' 		=> $this->session->userdata['logged_in']['id_gerai'],
				'id_warehouse'	=> htmlspecialchars($this->input->post('warehouse')),
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_penerimaan->sa veData($data);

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
		$this->form_validation->set_rules('warehouse', 'warehouse', 'required');

        $data   = [
            'No_Terima'     => htmlspecialchars($this->input->post('No_Terima')),
            'Tgl_Terima'    => htmlspecialchars($this->input->post('Tgl_Terima')),
            'Id_Supplier'   => htmlspecialchars($this->input->post('Id_Supplier')),
			'id_warehouse'	=> htmlspecialchars($this->input->post('warehouse')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
			
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_penerimaan->editData($where, $data);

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
            $cek_isi = $this->db->where('Id_Penerimaan', $key)->get('ta_rinc_penerimaan')->result_array();
            $Leng = count($cek_isi);

            if ($Leng > 0) {
                $result['Msg']      = 'No Penerimaan Sudah Di isi.';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query  = $this->m_penerimaan->deleteId($key);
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
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        foreach ($array as $key) {
            $data = $this->db->where(['Id' => $key])->get('ta_rinc_penerimaan')->result_array();
            $Kd_Produk = $data[0]['Kd_Produk'];
            $Qty_Hapus = $data[0]['Qty'];

            $Stok = $this->db->where(['Kd_Produk' => $Kd_Produk])->get('Tbl_Stok()')->result();
            $Sisa_Stok = $Stok[0]->Sisa_Stok;

            $Hasil_Stok = $Sisa_Stok - $Qty_Hapus;


            if ($Hasil_Stok < 0) {
                $result['Msg']      = 'Sisa Stok Tidak Mencukupi.';
                $result['Status']   = false;
                echo json_encode($result);

                die;
            } else {
                $query  = $this->m_penerimaan->deleteDetail($key);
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

    public function cekKode()
    {
        $Kode = $this->input->post('Kode');
        $Id = $this->input->post('Id');

        if ($Id != '') {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_penerimaan')->row('No_Terima');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_penerimaan->cekKode($Kode);
            }
        } else {
            $query = $this->m_penerimaan->cekKode($Kode);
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

            $query = $this->m_penerimaan->saveDetail($data);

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

            $query = $this->m_penerimaan->editDetail($where, $data);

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
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];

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
                    $count = 0;
                    $numrow = 1;
                    foreach ($sheet as $row) {
                        $Produk = $this->db->where('Kd_Produk', $row['A'])->get('ta_produk')->result();
                        if ($Produk != null) {
                            // echo "TRUE";

                            $CekInput = $this->db->get_where('ta_rinc_penerimaan', ['Id_Penerimaan' => $this->input->post('Id_Pene'), 'Kd_Produk' => $row['A']])->row_array();

                            if (!$CekInput) {
                                if ($numrow >= 1) {
                                    $Qty = ($row['C']) <= 0 ? 0 : $row['C'];

                                    if ($Qty > 0) {
                                        // $Harga = str_replace(',', '', $Produk[0]->Harga_6);
                                        $Harga = 0;
                                        $Dis = 0;
                                        $Harga_Kotor = 0;
                                        $Harga_Diskon = 0;
                                        $Harga_Bersih = 0;

                                        // array_push($data, array(

                                        // ));

                                        $data = [
                                            'Id_Penerimaan' => $this->input->post('Id_Pene'),
                                            'Kd_Produk'     => $row['A'],
                                            'Harga_Beli'    => (string) $Harga,
                                            'Discount'      => $Dis,
                                            'Qty'           => $Qty,
                                            'Jml_Harga'     => $Harga_Bersih,
                                            'Catatan'       => $row['H'],
                                            'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                                            'Tgl_Input'     => date('Y-m-d H:i:s'),
                                            'User_Update'   => null,
                                            'Tgl_Update'    => null,
											'id_gerai'   	=> $id_gerai,
                                        ];

                                        $query  = $this->db->insert('ta_rinc_penerimaan', $data);
                                        $count++;
                                    }
                                }
                            }


                            $numrow++;
                        }
                    }
                    // $this->db->insert_batch('ta_rinc_penerimaan', $data);
                    //delete file from server
                    @unlink('././file/excel/' . $data_upload['file_name']);

                    $result['Msg']          = 'Proses Import Success. Total Import ' . $count . ' Produk';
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

    public function GenerateNumber()
    {
        $Data = $this->m_base->generateNumber('ta_penerimaan', 'PEN');

        echo json_encode($Data);
    }
}
