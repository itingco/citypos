<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_taproduk');
        $this->load->model('m_tbl_produk');
    }

    public function index()
    {
        $dataheader['judul']    = 'Master Produk';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_taproduk.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();
        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_taproduk', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_taproduk->getData();
        echo json_encode($data);
    }

    private function check_file($url)
    {
        $result = get_headers($url);
        return stripos($result[0], "200 OK") ? true : false; //check if $result[0] has 200 OK
    }
   
	public function getServerData()
	{
		$list = $this->m_tbl_produk->get_datatables();
		$data = [];
		$start = (int) $this->input->post('start');
		$draw  = (int) $this->input->post('draw');
		$Num_Id = 1;

		foreach ($list as $field) {
			$url = (empty($field->Url_Img)) ? 'no-img.jpg' : $field->Url_Img;

			$out_h_6 = empty($field->Harga_6)
				? '<p>Belum Ada Harga 6</p>'
				: '<p>Harga : Rp. ' . number_format($field->Harga_6, 0, ',', '.') . '</p>';

			$out_h_HED = empty($field->Harga_HED)
				? '<p>Belum Ada Harga HED</p>'
				: '<p>Harga : Rp. ' . number_format($field->Harga_HED, 0, ',', '.') . '</p>';

			$out_h_HEN = empty($field->Harga_HEN)
				? '<p>Belum Ada Harga HEN</p>'
				: '<p>Harga : Rp. ' . number_format($field->Harga_HEN, 0, ',', '.') . '</p>';

			$out_h_HEP = empty($field->Harga_HEP)
				? '<p>Belum Ada Harga HEP</p>'
				: '<p>Harga : Rp. ' . number_format($field->Harga_HEP, 0, ',', '.') . '</p>';

			$spek = empty($field->Spesification)
				? '<p>-</p>'
				: '<label>Spesifikasi : ' . $field->Spesification . '</label>';

			$row   = [];

			// ❗ Jangan pakai <td> di sini, DataTables sudah bungkus sendiri
			$row[] = '<input type="checkbox" data-role="checkbox" class="pilih" name="pilih[]" value="' . $field->Id . '">';
			$row[] = $field->Kd_Produk;
			$row[] = $field->Nama_Produk;
			$row[] = $field->Keterangan;

			$row[] = '<div class="button toolt" data-tooltip-content="#tooltip-' . $Num_Id . '">Cek Detail</div>';
			$row[] = $field->Ket_Kategori;
			$row[] = $field->Satuan;
			$row[] = $field->Merek;
			$row[] = $field->Safety_Stok;
			$row[] = $field->Diskon;

			$path   = base_url('file/images/produk/' . $url);
			$nopath = base_url('file/images/produk/no-img.jpg');

			$imgSrc = $this->check_file($path) ? $path : $nopath;

			$row[] = '
				<img class="img-tumb" src="' . $imgSrc . '" alt="">
				<div class="tooltip_templates">
					<span id="tooltip-' . $Num_Id++ . '">
						<div class="row">
							<div class="">
								<img class="Img-Tooltip" src="' . $imgSrc . '" alt="">
							</div>
							<div class="cell detail-tools">
								<h5>' . $field->Nama_Produk . '</h5>
								' . $out_h_6 . '
								' . $out_h_HEN . '
								' . $out_h_HED . '
								' . $out_h_HEP . '
								' . $spek . '
							</div>
						</div>
					</span>
				</div>';

			$data[] = $row;
		}

		$output = [
			"draw"            => $draw,
			"recordsTotal"    => $this->m_tbl_produk->count_all(),
			"recordsFiltered" => $this->m_tbl_produk->count_filtered(),
			"data"            => $data,
		];

		echo json_encode($output);
	}


    public function getEdit($Id)
    {
        $data = $this->m_taproduk->getEdit($Id);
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

        // foreach ($this->input->post('Harga') as $key) {
        //     $H = str_replace('.', '', $key);
        //     array_push($Harga, $H);
        // }

        // $AllHarga = implode(';', $Harga);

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
            $Harga_1 = ($this->input->post('Harga_1')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_1'));
            $Harga_2 = ($this->input->post('Harga_2')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_2'));
            $Harga_3 = ($this->input->post('Harga_3')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_3'));
            $Harga_4 = ($this->input->post('Harga_4')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_4'));
            $Harga_5 = ($this->input->post('Harga_5')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_5'));
            $Harga_6 = ($this->input->post('Harga_6')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_6'));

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
                    // 'Harga'         => $AllHarga,
                    'Harga_1'         => $Harga_1,
                    'Harga_2'         => $Harga_2,
                    'Harga_3'         => $Harga_3,
                    'Harga_4'         => $Harga_4,
                    'Harga_5'         => $Harga_5,
                    'Harga_6'         => $Harga_6,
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
                    // 'Harga'         => $AllHarga,
                    'Harga_1'         => $Harga_1,
                    'Harga_2'         => $Harga_2,
                    'Harga_3'         => $Harga_3,
                    'Harga_4'         => $Harga_4,
                    'Harga_5'         => $Harga_5,
                    'Harga_6'         => $Harga_6,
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

            $query = $this->m_taproduk->saveData($data);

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

        // foreach ($this->input->post('Harga') as $key) {
        //     $H = str_replace('.', '', $key);
        //     array_push($Harga, $H);
        // }

        // $AllHarga = implode(';', $Harga);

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
            $Harga_1 = ($this->input->post('Harga_1')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_1'));
            $Harga_2 = ($this->input->post('Harga_2')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_2'));
            $Harga_3 = ($this->input->post('Harga_3')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_3'));
            $Harga_4 = ($this->input->post('Harga_4')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_4'));
            $Harga_5 = ($this->input->post('Harga_5')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_5'));
            $Harga_6 = ($this->input->post('Harga_6')) == '' ? 0 : str_replace('.', '', $this->input->post('Harga_6'));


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
                    $Url    = $this->m_taproduk->getUrl($this->input->post('Id'));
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
                        // 'Harga'         => $AllHarga,
                        'Harga_1'         => $Harga_1,
                        'Harga_2'         => $Harga_2,
                        'Harga_3'         => $Harga_3,
                        'Harga_4'         => $Harga_4,
                        'Harga_5'         => $Harga_5,
                        'Harga_6'         => $Harga_6,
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
                    // 'Harga'         => $AllHarga,
                    'Harga_1'         => $Harga_1,
                    'Harga_2'         => $Harga_2,
                    'Harga_3'         => $Harga_3,
                    'Harga_4'         => $Harga_4,
                    'Harga_5'         => $Harga_5,
                    'Harga_6'         => $Harga_6,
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
            $query = $this->m_taproduk->editData($where, $data);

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

            $Url    = $this->m_taproduk->getUrl($key);
            @unlink('././file/images/produk/' . $Url);

            $Produk = $this->db->get_where('ta_produk', ['Id' => $key])->result();
            $Kode = $Produk[0]->Kd_Produk;

            $Cek_Penerimaan = $this->db->get_where('ta_rinc_penerimaan')->result_array();
            $Cek_Transaksi = $this->db->get_where('ta_rinc_transaksi')->result_array();

            if ($Cek_Penerimaan || $Cek_Transaksi) {
                $result['Msg']      = 'Kode Produk Sudah Digunakan.';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query  = $this->m_taproduk->deleteId($key);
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
        $Id = $this->input->post('Id');
        $Kode = $this->input->post('Kode');

        if ($Id != null) {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_produk')->row('Kd_Produk');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_taproduk->cekKode($Kode);
            }
        } else {
            $query = $this->m_taproduk->cekKode($Kode);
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
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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
                $notin = 0;
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kategori = "";
                        if ($row['J'] == 'AIR TOOLS') {
                            $Kategori = "AIRTOOLS";
                        } else if ($row['J'] == 'POWER TOOLS') {
                            $Kategori = "PWRTOOLS";
                        } else if ($row['J'] == 'POWER TOOLS ACCESORIES') {
                            $Kategori = "PTA";
                        } else if ($row['J'] == 'HAND TOOLS') {
                            $Kategori = "HANDTOOLS";
                        } else if ($row['J'] == 'CORDLESS TOOLS') {
                            $Kategori = "CORDTOOLS";
                        } else if ($row['J'] == 'SAFETY PRODUCT') {
                            $Kategori = "SAFETYPRO";
                        } else if ($row['J'] == 'HARDWARE TOOLS') {
                            $Kategori = "HARDTOOLS";
                        } else if ($row['J'] == 'MEASURING TOOLS') {
                            $Kategori = "MEASURING";
                        } else if ($row['J'] == 'SUPER SELECT') {
                            $Kategori = "SS";
                        } else if ($row['J'] == 'WELDING MACHINE') {
                            $Kategori = "OTHER";
                        } else if ($row['J'] == 'OTHER TOOLS') {
                            $Kategori = "OTHER";
                        } else {
                            $Kategori = $row['J'];
                        }

                        $data = [
                            'Kd_Produk'     => $row['A'],
                            'Barcode'       => $row['B'],
                            'Nama'          => $row['C'],
                            'Harga_1'       => (string) str_replace(',', '', $row['D']),
                            'Harga_2'       => (string) str_replace(',', '', $row['E']),
                            'Harga_3'       => (string) str_replace(',', '', $row['F']),
                            'Harga_4'       => (string) str_replace(',', '', $row['G']),
                            'Harga_5'       => (string) str_replace(',', '', $row['H']),
                            'Harga_6'       => (string) str_replace(',', '', $row['I']),
                            'Kd_Kategori'   => $Kategori,
                            'Satuan'        => $row['K'],
                            'Jenis'         => $row['L'], // Delete
                            'Merek'         => $row['M'],
                            'Keterangan'    => (string) $row['N'],
                            'Safety_Stok'   => ($row['O']) == '' ? 0 : $row['O'],
                            'Diskon'        => ($row['P']) == '' ? 0 : (string) str_replace('%', '', $row['P']),
                            'Url_Img'       => $row['A'] . '.jpg',
                            // 'Url_Img'       => $row['N'],
                            'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                            'Tgl_Input'     => date('Y-m-d H:i:s'),
                            'User_Update'   => null,
                            'Tgl_Update'    => null,
                        ];

                        $cekData = $this->db->get_where('ta_produk', ['Kd_Produk' => $row['A']])->row_array();

                        if (!$cekData) {
                            if ($row['A'] != "" || $row['A'] != null) {
                                $query  = $this->db->insert('ta_produk', $data);
                                $count++;
                            }
                        } else {
                            $notin++;
							
                        }
                        // array_push($data, array(

                        // ));
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk';
                $result['MsgUpload']    = '';
                $result['OldProduk']    = $notin;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }


    public function ImportPerubahanHarga()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];

                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode) {
                            $Data = [
                                'Harga_1'       => (string) str_replace(',', '', $row['D']),
                                'Harga_2'       => (string) str_replace(',', '', $row['E']),
                                'Harga_3'       => (string) str_replace(',', '', $row['F']),
                                'Harga_4'       => (string) str_replace(',', '', $row['G']),
                                'Harga_5'       => (string) str_replace(',', '', $row['H']),
                                'Harga_6'       => (string) str_replace(',', '', $row['I']),
                                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Update'    => date('Y-m-d H:i:s')
                            ];

                            $where = ['Kd_Produk' => $Kd_Produk];
                            $query = $this->m_taproduk->editData($where, $Data);
                            $count++;
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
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

    public function ImportHargaDiskon()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $arrayNoIn = [];
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];

                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode) {
                            $Data = [
                                'Harga_3'       => (string) str_replace(',', '', $row['F']),
                                'Diskon'        => ($row['P']) == '' ? 0 : (string) str_replace('%', '', $row['P']),
                                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Update'    => date('Y-m-d H:i:s')
                            ];

                            $where = ['Kd_Produk' => $Kd_Produk];
                            $query = $this->m_taproduk->editData($where, $Data);
                            $count++;
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
                $result['MsgUpload']    = '';
                $result['DataNotIn']    = $arrayNoIn;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }

    public function ImportDiskon()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $arrayNoIn = [];
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];

                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode) {
                            $Data = [
                                'Diskon'        => ($row['C']) == '' ? 0 : (string) str_replace('%', '', $row['C']),
                                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Update'    => date('Y-m-d H:i:s')
                            ];

                            $where = ['Kd_Produk' => $Kd_Produk];
                            $query = $this->m_taproduk->editData($where, $Data);
                            $count++;
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
                $result['MsgUpload']    = '';
                $result['DataNotIn']    = $arrayNoIn;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }

    public function ImportBarcode()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $arrayNoIn = [];
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];
                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode && $row['B'] != "") {
                            $Data = [
                                'Barcode'       => (string) $row['B'],
                                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Update'    => date('Y-m-d H:i:s')
                            ];

                            $where = ['Kd_Produk' => $Kd_Produk];
                            $query = $this->m_taproduk->editData($where, $Data);
                            $count++;
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
                $result['MsgUpload']    = '';
                $result['DataNotIn']    = $arrayNoIn;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }

    public function ImportBerat()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $arrayNoIn = [];
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];
                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode && $row['F'] != "") {
                            $Data = [
                                'Berat'         => (string) $row['F'],
                                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                'Tgl_Update'    => date('Y-m-d H:i:s')
                            ];

                            $where = ['Kd_Produk' => $Kd_Produk];
                            $query = $this->m_taproduk->editData($where, $Data);
                            $count++;
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
                $result['MsgUpload']    = '';
                $result['DataNotIn']    = $arrayNoIn;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }

public function ImportHarga6()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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

                // $data = array();
                $count = 0;
                $notin = 0;
                $arrayNoIn = [];
                $numrow = 1;
                foreach ($sheet as $row) {
                    if ($numrow > 1) {
                        $Kd_Produk = $row['A'];
                        $cekKode = $this->db->get_where('ta_produk', ['Kd_Produk' => $Kd_Produk])->row_array();

                        // Cek Kode Produk
                        if ($cekKode) {
                            if ($row['C'] != "" || $row['C'] != "0") {
                                $Data = [
                                    'Harga_6'       => (string) str_replace(',', '', $row['C']),
                                    'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                                    'Tgl_Update'    => date('Y-m-d H:i:s')
                                ];
                                $where = ['Kd_Produk' => $Kd_Produk];
                                $query = $this->m_taproduk->editData($where, $Data);
                                $count++;
                            }
                        } else {
                            $notin++;
                            array_push($arrayNoIn, $Kd_Produk);
                        }
                    }
                    $numrow++;
                }
                // $this->db->insert_batch('ta_produk', $data);
                //delete file from server
                @unlink('././file/excel/' . $data_upload['file_name']);

                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk, Dan ' . $notin . ' Data Gagal Di Import.';
                $result['MsgUpload']    = '';
                $result['DataNotIn']    = $arrayNoIn;
                $result['Status']       = true;
            }
        } else {
            $result['Msg']          = 'File Excel Tidak Ditemukan';
            $result['MsgUpload']    = '';
            $result['Status']       = false;
        }

        echo json_encode($result);
    }

public function UpdateSatuan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $config['upload_path']      = '././file/excel/';
        $config['allowed_types']    = 'xls|csv|xlsx';
        $config['max_size']         = 2000;
        $config['encrypt_name']     = true;

        // Load plugin PHPExcel nya
        include APPPATH . 'third_party/PHPExcel.php';
        $this->upload->initialize($config);

        // Cek File
        if (!empty($_FILES['file_produk']['name'])) {
            // Cek Status Upload File
            if (!$this->upload->do_upload("file_produk")) {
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
                $notin = 0;
                $numrow = 0;

                foreach ($sheet as $row) {
                    if ($numrow > 0) {
                        $data = [
                            'Satuan'    => $row['C']
                        ];

                        $where = [
                            'Kd_Produk' => $row['A']
                        ];
                        $cekData = $this->db->get_where('ta_produk', ['Kd_Produk' => $row['A']])->row_array();

                        if ($cekData) {
                            $query  = $this->m_base->editData('ta_produk', $data, $where);
                            $count++;
                        } else {
                            $notin++;
                        }
                    }
                    $numrow++;
                }
                @unlink('././file/excel/' . $data_upload['file_name']);
                $result['Msg']          = 'Proses Import Success. Total Data Yang Diimport : ' . $count . ' Produk';
                $result['MsgUpload']    = '';
                $result['OldProduk']    = $notin;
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
