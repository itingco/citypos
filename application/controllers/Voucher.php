<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Voucher extends CI_Controller
{

	public $table      = "ta_voucher";
	public $table_rinc = "ta_bonus_item_rinc";
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_voucher');
		$this->load->model('m_customer');
		$this->load->helper('kupon');
		$this->load->helper('dir');
		$this->load->helper('download');
		$this->load->helper('string');
	}

	public function index()
	{
		$dataheader['judul']    = 'Bonus Item';
		$dataheader['css']      = ''; // 
		$datafooter['js']       = "s_voucher.js?v=date(Y-m-d hh:ii:ss)"; // 
		$dataheader['Data']     = addMenu();

		$data['Satuan']         = $this->db->get('ref_satuan')->result_array();
		$data['Produk']         = $this->db->get('ta_produk')->result_array();
		$data['Menu']           = isAksi($this->uri->segment(1));

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_voucher', $data);
		$this->load->view('templates/footer', $datafooter);
	}

	public function getData()
	{
		$data = $this->m_voucher->getData();
		echo json_encode($data);
	}

	public function getEditData()
	{
		$Id = $this->input->post('Id');
		$data = $this->m_voucher->getEditData($Id);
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

		$this->form_validation->set_rules('no_voucher', 'no_voucher', 'required');
		$this->form_validation->set_rules('nominal', 'nominal', 'required');
		$this->form_validation->set_rules('sumber', 'sumber', 'required');
		$this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		$this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		$this->form_validation->set_rules('jenis_nominal', 'jenis_nominal', 'required');
		// $this->form_validation->set_rules('Status', 'Status', 'required');

		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			$nominal = str_replace('.', '', $this->input->post('nominal'));

			$data   = [
				'no_voucher'     => htmlspecialchars($this->input->post('no_voucher')),
				'nominal'   => $nominal,
				'Sumber'           => htmlspecialchars($this->input->post('sumber')),
				'Status'        => htmlspecialchars($this->input->post('Status')),				
				'Tgl_Berlaku'     => htmlspecialchars($this->input->post('tgl_berlaku')) . ' ' . htmlspecialchars($this->input->post('waktu_berlaku')),
				'Tgl_Expired'     => htmlspecialchars($this->input->post('tgl_expired')) . ' ' . htmlspecialchars($this->input->post('waktu_expired')),
				'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Input'     => date('Y-m-d H:i:s'),
				'jenis_nominal'	=> htmlspecialchars($this->input->post('jenis_nominal')),
				'is_single_use'	=> htmlspecialchars($this->input->post('is_single_use')),
				'Customer_Id'	=> htmlspecialchars($this->input->post('customer')),
				'jenis_voucher'	=> htmlspecialchars($this->input->post('jenis_voucher')),
				'can_combine_with_disc_store' => htmlspecialchars($this->input->post('can_combine_with_disc_store'))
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
		$this->form_validation->set_rules('no_voucher', 'no_voucher', 'required');
		$this->form_validation->set_rules('nominal', 'nominal', 'required');
		$this->form_validation->set_rules('sumber', 'sumber', 'required');
		$this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		$this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		$this->form_validation->set_rules('jenis_nominal', 'jenis_nominal', 'required');

		$nominal = str_replace('.', '', $this->input->post('nominal'));
		$data   = [
			'no_voucher'     => htmlspecialchars($this->input->post('no_voucher')),
			'nominal'   => $nominal,
			'Sumber'           => htmlspecialchars($this->input->post('sumber')),
			'Status'        => htmlspecialchars($this->input->post('Status')),				
			'Tgl_Berlaku'     => htmlspecialchars($this->input->post('tgl_berlaku')) . ' ' . htmlspecialchars($this->input->post('waktu_berlaku')),
			'Tgl_Expired'     => htmlspecialchars($this->input->post('tgl_expired')) . ' ' . htmlspecialchars($this->input->post('waktu_expired')),
			'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Update'    => date('Y-m-d H:i:s'),
			'jenis_nominal'	=> htmlspecialchars($this->input->post('jenis_nominal')),
			'is_single_use'	=> htmlspecialchars($this->input->post('is_single_use')),
			'Customer_Id'	=> htmlspecialchars($this->input->post('customer')),
			'jenis_voucher'	=> htmlspecialchars($this->input->post('jenis_voucher')),
			'can_combine_with_disc_store' => htmlspecialchars($this->input->post('can_combine_with_disc_store'))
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

	public function deleteDetail()
	{
		$array = $this->input->post('array');

		foreach ($array as $key) {
			$where = ['Id' => $key];
			$query  = $this->m_base->deleteData($this->table_rinc, $where);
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

	public function getCustomer()
	{
		$data = $this->m_customer->getAllCustomer();
		echo json_encode($data);
	}

	public function generate()
	{
		$this->form_validation->set_rules('no_voucher', 'no_voucher', 'required');
		$this->form_validation->set_rules('nominal', 'nominal', 'required');
		$this->form_validation->set_rules('sumber', 'sumber', 'required');
		$this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		$this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		$this->form_validation->set_rules('jenis_nominal', 'jenis_nominal', 'required');
		$this->form_validation->set_rules('jenis_voucher', 'jenis_voucher', 'required');
		$this->form_validation->set_rules('kuantiti', 'kuantiti', 'required');
		$this->form_validation->set_rules('is_single_use', 'is_single_use', 'required');
		$this->form_validation->set_rules('can_combine_with_disc_store', 'can_combine_with_disc_store', 'required');
	
		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			$kuantiti = htmlspecialchars($this->input->post('kuantiti'));
			$nominal = str_replace('.', '', $this->input->post('nominal'));
			$no_voucher = htmlspecialchars($this->input->post('no_voucher'));
			$arr = [];
	
			$data   = [
				'nominal'   => $nominal,
				'Sumber'    => htmlspecialchars($this->input->post('sumber')),
				'Status'    => htmlspecialchars($this->input->post('Status')),
				'Tgl_Berlaku' => htmlspecialchars($this->input->post('tgl_berlaku')) . ' ' . htmlspecialchars($this->input->post('waktu_berlaku')),
				'Tgl_Expired' => htmlspecialchars($this->input->post('tgl_expired')) . ' ' . htmlspecialchars($this->input->post('waktu_expired')),
				'User_Input' => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Input'  => date('Y-m-d H:i:s'),
				'jenis_nominal' => htmlspecialchars($this->input->post('jenis_nominal')),
				'is_single_use' => htmlspecialchars($this->input->post('is_single_use')),
				'Customer_Id' => htmlspecialchars($this->input->post('customer')),
				'jenis_voucher' => htmlspecialchars($this->input->post('jenis_voucher')),
				'can_combine_with_disc_store' => htmlspecialchars($this->input->post('can_combine_with_disc_store'))
			];
	
			for ($i = 1; $i <= $kuantiti; $i++) {
				$formattedNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
				$data['no_voucher'] = $no_voucher . $formattedNumber;
				array_push($arr, $data);
			}
	
			$query = $this->m_base->saveBatch($this->table, $arr);
	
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
	

	public function generateSaveKupon()
	{
		$this->form_validation->set_rules('no_voucher', 'no_voucher', 'required');
		$this->form_validation->set_rules('nominal', 'nominal', 'required');
		$this->form_validation->set_rules('sumber', 'sumber', 'required');
		$this->form_validation->set_rules('tgl_berlaku', 'tgl_berlaku', 'required');
		$this->form_validation->set_rules('tgl_expired', 'tgl_expired', 'required');
		$this->form_validation->set_rules('jenis_nominal', 'jenis_nominal', 'required');
		$this->form_validation->set_rules('jenis_voucher', 'jenis_voucher', 'required');
		$this->form_validation->set_rules('kuantiti', 'kuantiti', 'required');
		$this->form_validation->set_rules('is_single_use', 'is_single_use', 'required');
		// $this->form_validation->set_rules('Status', 'Status', 'required');

		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			$kuantiti = htmlspecialchars($this->input->post('kuantiti'));
			$nominal = str_replace('.', '', $this->input->post('nominal'));
			$no_voucher = htmlspecialchars($this->input->post('no_voucher'));
			$arr = [];

			$data   = [
				'nominal'          => $nominal,
				'Sumber'           => htmlspecialchars($this->input->post('sumber')),
				'Status'           => htmlspecialchars($this->input->post('Status')),
				'Tgl_Berlaku'      => htmlspecialchars($this->input->post('tgl_berlaku')) . ' ' . htmlspecialchars($this->input->post('waktu_berlaku')),
				'Tgl_Expired'      => htmlspecialchars($this->input->post('tgl_expired')) . ' ' . htmlspecialchars($this->input->post('waktu_expired')),
				'User_Input'       => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Input'        => date('Y-m-d H:i:s'),
				'jenis_nominal'	   => htmlspecialchars($this->input->post('jenis_nominal')),
				'is_single_use'	   => htmlspecialchars($this->input->post('is_single_use')),
				'Customer_Id'	   => htmlspecialchars($this->input->post('customer')),
				'jenis_voucher'	   => htmlspecialchars($this->input->post('jenis_voucher'))
			];

			for ($i = 1; $i <= $kuantiti; $i++) {
				$formattedNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
				$data['no_voucher'] = $no_voucher . $formattedNumber;
				array_push($arr, $data);
			}
			// $query = $this->m_base->saveData($this->table, $data);
			$query = $this->m_base->saveBatch($this->table, $arr);

			if ($query == true) {
				$this->createCardFromData($arr);
				$result['Msg']       = 'Save Success';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error()['message'];
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}


	// public function getNoVoucher($no_voucher)
	// {
	// 	$formattedNumber = str_pad($i, 3, '0', STR_PAD_LEFT);
	// 	$no_temp = $no_voucher . $formattedNumber;
	// 	$vouchers = $this->m_voucher->checkVoucherExist($no_temp);
	// 	if ($vouchers) {
	// 		return $this->getNoVoucher($no_temp);
	// 	} else {
	// 		return $no_temp;
	// 	}
	// }

	public function createCardFromData($arr = [])
	{
		try {
			foreach ($arr as $key => $data) {
				$this->createCard($data['no_voucher'], $data['Tgl_Berlaku'], $data['Tgl_Expired'], $data['nominal']);
			}
			// $path_download = $this->download();
			// // $this->getZipFile($path_download);
			// $data = file_get_contents($path_download);
			// force_download('kartu_voucher', $data);
			return true;
		} catch (\Throwable $th) {
			return false;
		}
	}

	public function createCard($no_voucher, $from_date, $end_date, $nominal)
	{
		$card_path = FCPATH . '/file/images/voucher_card_december/';

		if (!file_exists($card_path)) {
			mkdir($card_path, 0777, true);
		}

		$date_from = date_create($from_date);
		$from_date = date_format($date_from, 'd M Y');
		$date_end = date_create($end_date);
		$end_date = date_format($date_end, 'd M Y');


		$range_time = $from_date . ' - ' . $end_date;

		return createFrontCard2($card_path, $no_voucher, $range_time, $nominal);

		// chown('file/images/qrcode_temp', 777);
		// array_map('unlink', glob('file/images/qrcode_temp/*.png'));

	}

	public function download()
	{
		$front_card_images = FCPATH . "/file/images/voucher_card/";

		$filename = FCPATH . '/file/archives_temp/voucher_card_' . date('Ymd') . '.zip';
		// $dir = 'file/images/member_card/';
		try {
			$zip = new ZipArchive();
			if ($zip->open($filename, ZipArchive::CREATE || ZipArchive::OVERWRITE) !== TRUE) {
				echo json_encode("cannot open <$filename>\n");
			}
			$zipped = createZip($zip, $front_card_images)->close();
			if ($zipped) {
				deleteDir(FCPATH . 'file/images/voucher_card/');
				// $this->getZipFile();
			}
			return $filename;
		} catch (\Throwable $th) {
			echo json_encode($th->getMessage());
			return false;
		}
	}

	public function getZipFile($file_path)
	{
		// $file_path = 'file/archives_temp/member_cards_' . date('Ymd') . '.zip';
		try {
			if (file_exists($file_path)) {
				//Define header information
				header('Content-Description: File Transfer');
				// header("Content-Type: application/zip");

				header('Content-Type: application/octet-stream');
				header("Cache-Control: no-cache, must-revalidate");
				header("Expires: 0");
				header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
				header('Content-Length: ' . filesize($file_path));
				header('Pragma: public');

				//Clear system output buffer
				flush();

				//Read the size of the file
				readfile($file_path, true);

				//Terminate from the script
				// array_map('unlink', glob('file/archives_temp/*.zip'));
				// array_map('unlink', glob('file/images/member_card/depan/*.png'));
				// array_map('unlink', glob('file/images/member_card/belakang/*.png'));
				die();
				$result['Msg'] = 'Download Success';
				$result['Status'] = true;
			} else {
				$result['Msg'] = 'File do not exist';
				$result['Status'] = false;
			}
		} catch (\Throwable $th) {
			$result['Msg'] = $th->getMessage();
			$result['Status'] = false;
		}
		echo json_encode($result);
	}
}
