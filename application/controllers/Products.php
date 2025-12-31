<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_tbl_produk_ascend');
		date_default_timezone_set('Asia/Jakarta');
	}

	public function index()
	{
		$dataheader['judul']    = 'Master Produk';
		$dataheader['css']      = ''; // 
		$datafooter['js']       = ''; // 
		$dataheader['Data']     = addMenu();

		// $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();
		// $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
		// $data['Menu']           = isAksi($this->uri->segment(1));

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_taproducts');
		$this->load->view('templates/footer', $datafooter);
	}

	public function getTestdata()
	{
		$dataProduk = $this->m_tbl_produk_ascend->get_data();
		echo json_encode($dataProduk);
		// echo "ada";

	}

	public function getData()
	{
		// Datatables Variables
		// $dataProduk = $this->m_tbl_produk_ascend->get_data();
		// echo json_encode($dataProduk);
		// return false;

		$draw = intval($this->input->get("draw"));
		$start = intval($this->input->get("start"));
		$length = intval($this->input->get("length"));


		$dataProduk = $this->m_tbl_produk_ascend->get_data();

		$data = array();

		foreach ($dataProduk->result() as $r) {

			$data[] = array(
				//   $saran= '<td class="text-center"><button class="button btn-xs info" onclick="getSaran(\''.$r->no_hp.'\');" >Lihat</button></td>',
				//   $r->nik,
				$r->kd_produk,
				$r->nama_produk,
				$r->kategori,
				//   $r->satuan,
				$gbr = '<td><img class="img-tumb" src="' . base_url('file/images/produk/' . $r->kd_produk) . '.jpg" alt=""></td>',
				//   $r->provinsi,
				//   $r->kabupaten,
				//   $r->kecamatan,
				//   $r->kelurahan,
				//   $r->jalan,
				//    $r->saran,
			);
		}

		$output = array(
			"draw" => $draw,
			"recordsTotal" => $dataProduk->num_rows(),
			"recordsFiltered" => $dataProduk->num_rows(),
			"data" => $data
		);
		echo json_encode($output);
		exit();
	}


	public function updateProduk()
	{

		$dataProduk = $this->m_tbl_produk_ascend->get_data_ingco();
		$data = array();
		$count = 0;
		$notin = 0;
		$numrow = 1;
		$satuan = '';
		// echo json_encode($test);
		if ($dataProduk) {
			// echo json_encode($dataProduk->result());
			foreach ($dataProduk->result() as $r) {

				if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 == null) {
					$satuan = $r->UOM;
				} else if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 != null) {
					$satuan = $r->UOM1;
				} else if ($r->UOM3 == null && $r->UOM2 != null) {
					$satuan = $r->UOM2;
				}
				$Kategori = "";
				if ($r->kategori == 'AIR TOOLS') {
					$Kategori = "AIRTOOLS";
				} else if ($r->kategori == 'POWER TOOLS') {
					$Kategori = "PWRTOOLS";
				} else if ($r->kategori == 'POWER TOOLS ACCESSORIES') {
					$Kategori = "PTA";
				} else if ($r->kategori == 'HAND TOOLS') {
					$Kategori = "HANDTOOLS";
				} else if ($r->kategori == 'CORDLESS TOOLS') {
					$Kategori = "CORDTOOLS";
				} else if ($r->kategori == 'SAFETY PRODUCTS') {
					$Kategori = "SAFETYPRO";
				} else if ($r->kategori == 'HARDWARE TOOLS') {
					$Kategori = "HARDTOOLS";
				} else if ($r->kategori == 'MEASURING TOOLS') {
					$Kategori = "MEASURING";
				} else if ($r->kategori == 'SUPER SELECT') {
					$Kategori = "SS";
				} else if ($r->kategori == 'WELDING MACHINES') {
					$Kategori = "WELMACHINE";
				} else if ($r->kategori == 'GARDEN TOOLS') {
					$Kategori = "GTL";
				} else if ($r->kategori == 'OTHER TOOLS') {
					$Kategori = "OTHER";
				} else {
					$Kategori = $r->kategori;
				}



				$Produk = $this->db->where('Kd_Produk', $r->kd_produk)->get('ta_produk')->result();
				if ($Produk != null) {

					//Update Produk


					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						// 'Harga'    	=> substr($r->Harga_HET, 0,-5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'kd_kategori_ascend'  => $r->kd_kategori,
						'UOM'           => $satuan,
						'Kd_Kategori'     => $Kategori,
						'Satuan'		=> $satuan,
						'Spesification'	=> $r->spesifikasi,
						'Merek'			=> $r->brands,
						'Tipe'			=> 'INGCO',
						// 'Diskon'		=> 0,
						// 'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						// 'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Update'    => date('Y-m-d H:i:s'),
						// 'Url_Img'		=> $r->kd_produk.'.jpg',
						// 'id_gerai'   	=> $id_gerai,
					];

					$this->db->where('Kd_Produk', $r->kd_produk);
					$this->db->update('ta_produk', $data);
					$count++;
				} else {

					// Insert Produk 

					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						// 'Harga'   	=> substr($r->Harga_HET, 0,-5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'kd_kategori_ascend'      => $r->kd_kategori,
						'UOM'           => $satuan,
						'Satuan'		=> $satuan,
						'Kd_Kategori'   => $r->kd_kategori,
						'Spesification'	=> $r->spesifikasi,
						'Merek'			=> $r->brands,
						'Tipe'			=> 'INGCO',
						'Diskon'		=> 0,
						'Safety_Stok'   => 0,
						'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => null,
						'Tgl_Update'    => null,
						'Url_Img'		=> $r->kd_produk . '.jpg',
					];

					$query  = $this->db->insert('ta_produk', $data);
					$notin++;
				}
			}

			$result['Msg']          = 'Proses Update Success. Total Data Yang Diupdate : ' . $count . ' Produk dan Total data yang diInput :' . $notin . ' Produk';
			$result['Status']       = true;
		} else {
			$result['Msg']          = 'Gagal Update Produk';
			$result['Status']       = false;
		}
		
		log_message('debug', "update_item_ingco: " . $result['Msg']);
		echo json_encode($result);
	}

	public function updateProdukSmi()
	{
		// Matikan db_debug supaya query error tidak stop script
		$old_db_debug       = $this->db->db_debug;
		$this->db->db_debug = FALSE;

		// ==== 1. Ambil data SMI (HET, HED, HEN, HEP) ====
		$dataProduk     = $this->m_tbl_produk_ascend->get_data_smi();       // HET (PriceLevelID = 1)
		$dataProduk_hed = $this->m_tbl_produk_ascend->get_data_smi_HED();   // HED (PriceLevelID = 9)
		$dataProduk_hen = $this->m_tbl_produk_ascend->get_data_smi_HEN();   // HEN (PriceLevelID = 8)
		$dataProduk_hep = $this->m_tbl_produk_ascend->get_data_smi_HEP();   // HEP (PriceLevelID = 10)

		// ==== 2. Build map HED, HEN, HEP: kd_produk -> harga ====
		$hedMap = [];
		if ($dataProduk_hed) {
			foreach ($dataProduk_hed->result() as $h) {
				$kode = trim($h->kd_produk);
				$hedMap[$kode] = isset($h->Harga_HED) ? (string)$h->Harga_HED : '0';
			}
		}

		$henMap = [];
		if ($dataProduk_hen) {
			foreach ($dataProduk_hen->result() as $h) {
				$kode = trim($h->kd_produk);
				$henMap[$kode] = isset($h->Harga_HEN) ? (string)$h->Harga_HEN : '0';
			}
		}

		$hepMap = [];
		if ($dataProduk_hep) {
			foreach ($dataProduk_hep->result() as $h) {
				$kode = trim($h->kd_produk);
				$hepMap[$kode] = isset($h->Harga_HEP) ? (string)$h->Harga_HEP : '0';
			}
		}

		$count   = 0;
		$notin   = 0;
		$failed  = [];
		$satuan  = '';

		if ($dataProduk && $dataProduk->num_rows() > 0) {

			foreach ($dataProduk->result() as $r) {

				$kdProduk     = trim($r->kd_produk);
				$kdKategoriSm = $r->kd_kategori; // bisa null

				// ==== Satuan ====
				if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 == null) {
					$satuan = $r->UOM;
				} else if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 != null) {
					$satuan = $r->UOM1;
				} else if ($r->UOM3 == null && $r->UOM2 != null) {
					$satuan = $r->UOM2;
				} else {
					$satuan = $r->UOM3 ?: ($r->UOM2 ?: ($r->UOM1 ?: $r->UOM));
				}

				// ==== Harga ====
				// HET → pakai substr seperti biasa
				$hargaHET = isset($r->Harga_HET) ? (string)$r->Harga_HET : '';
				$hargaHET = (strlen($hargaHET) > 5) ? substr($hargaHET, 0, -5) : $hargaHET;

				// HED, HEN, HEP dari map (tanpa substr)
				$hargaHED = isset($hedMap[$kdProduk]) ? $hedMap[$kdProduk] : '';
				$hargaHEN = isset($henMap[$kdProduk]) ? $henMap[$kdProduk] : '';
				$hargaHEP = isset($hepMap[$kdProduk]) ? $hepMap[$kdProduk] : '';

				// ==== Cek exist di ta_produk ====
				$this->db->reset_query();
				$Produk = $this->db->where('Kd_Produk', $kdProduk)->get('ta_produk');
				$exists = $Produk && $Produk->num_rows() > 0;

				if ($exists) {
					// =========================
					// UPDATE PRODUK EXISTING
					// =========================
					$data = [
						'Nama'                => $r->nama_produk,
						'Kd_Produk'           => $kdProduk,
						'Harga_6'             => $hargaHET,
						'Harga_HED'           => $hargaHED,
						'Harga_HEN'           => $hargaHEN,
						'Harga_HEP'           => $hargaHEP, // ✅ BARU
						'kd_kategori_ascend'  => $kdKategoriSm,      // boleh null
						'UOM'                 => $satuan,
						'Satuan'              => $satuan,
						'Spesification'       => $r->spesifikasi,
						'Merek'               => $r->brands,
						'Tipe'                => 'SMI',
						'User_Update'         => $this->session->userdata['logged_in']['Id_User'] ?? 1,
						'Tgl_Update'          => date('Y-m-d H:i:s'),
					];

					// ⚠️ Kd_Kategori di ta_produk NOT NULL → JANGAN set ke NULL
					// Kalau dari SMI-nya ada nilai, baru set.
					if (!empty($kdKategoriSm)) {
						$data['Kd_Kategori'] = $kdKategoriSm;
					}
					// Kalau kosong → biarkan kategori lama di ta_produk (tidak di-update)

					$this->db->reset_query();
					$this->db->where('Kd_Produk', $kdProduk);
					$ok = $this->db->update('ta_produk', $data);

					if (!$ok) {
						$error = $this->db->error();
						$failed[] = [
							'kd_produk'   => $kdProduk,
							'nama_produk' => $r->nama_produk,
							'action'      => 'update',
							'error_code'  => $error['code'] ?? null,
							'error_msg'   => $error['message'] ?? 'Unknown error'
						];
						// skip & lanjut ke item berikutnya
						continue;
					}

					$count++;

				} else {

					// =========================
					// INSERT PRODUK BARU
					// =========================

					// Di INSERT, Kd_Kategori wajib ada (NOT NULL). 
					// Kalau kdKategoriSm kosong → SKIP item ini.
					if (empty($kdKategoriSm)) {
						$failed[] = [
							'kd_produk'   => $kdProduk,
							'nama_produk' => $r->nama_produk,
							'action'      => 'insert',
							'error_code'  => 'KD_KATEGORI_NULL',
							'error_msg'   => 'Kd_Kategori SMI kosong, tidak bisa insert karena kolom NOT NULL'
						];
						continue;
					}

					$data = [
						'Nama'                => $r->nama_produk,
						'Kd_Produk'           => $kdProduk,
						'Harga_6'             => $hargaHET,
						'Harga_HED'           => $hargaHED,
						'Harga_HEN'           => $hargaHEN,
						'Harga_HEP'           => $hargaHEP, // ✅ BARU
						'kd_kategori_ascend'  => $kdKategoriSm,
						'UOM'                 => $satuan,
						'Satuan'              => $satuan,
						'Kd_Kategori'         => $kdKategoriSm,   // wajib ada di insert
						'Spesification'       => $r->spesifikasi,
						'Merek'               => $r->brands,
						'Tipe'                => 'SMI',
						'Diskon'              => 0,
						'Safety_Stok'         => 0,
						'User_Input'          => $this->session->userdata['logged_in']['Id_User'] ?? 1,
						'Tgl_Input'           => date('Y-m-d H:i:s'),
						'User_Update'         => null,
						'Tgl_Update'          => null,
						'Url_Img'             => $kdProduk . '.jpg',
					];

					$this->db->reset_query();
					$ok = $this->db->insert('ta_produk', $data);

					if (!$ok) {
						$error = $this->db->error();
						$failed[] = [
							'kd_produk'   => $kdProduk,
							'nama_produk' => $r->nama_produk,
							'action'      => 'insert',
							'error_code'  => $error['code'] ?? null,
							'error_msg'   => $error['message'] ?? 'Unknown error'
						];
						// skip & lanjut
						continue;
					}

					$notin++;
				}
			}

			$msg = 'Proses Update Selesai. '
				. 'Total diupdate: ' . $count . ' produk, '
				. 'total diinput: ' . $notin . ' produk.';

			if (!empty($failed)) {
				$msg .= ' Gagal: ' . count($failed) . ' produk.';
			}

			$result['Msg']    = $msg;
			$result['Status'] = true;
			$result['Failed'] = $failed;

		} else {
			$result['Msg']    = 'Gagal Update Produk (data SMI kosong)';
			$result['Status'] = false;
			$result['Failed'] = [];
		}

		// balikin db_debug
		$this->db->db_debug = $old_db_debug;

		echo json_encode($result);
	}



	public function updateItemPromo()
	{
		$dataProduk = $this->m_tbl_produk_ascend->get_data_promo();
		$data = array();
		$count = 0;
		$notin = 0;
		$numrow = 1;
		$satuan = '';
		if ($dataProduk) {
			foreach ($dataProduk->result() as $r) {

				if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 == null) {
					$satuan = $r->UOM;
				} else if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 != null) {
					$satuan = $r->UOM1;
				} else if ($r->UOM3 == null && $r->UOM2 != null) {
					$satuan = $r->UOM2;
				}


				$Produk = $this->db->where('Kd_Produk', $r->kd_produk)->get('ta_produk')->result();
				if ($Produk != null) {

					//Update Produk


					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						'Harga'    		=> substr($r->Harga_HET, 0, -5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'UOM'           => $satuan,
						'Kd_Kategori'     => 'PROMO',
						'Satuan'		=> $satuan,
						// 'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						// 'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Update'    => date('Y-m-d H:i:s'),
						// 'Url_Img'		=> $r->kd_produk.'.jpg',
						// 'id_gerai'   	=> $id_gerai,
					];

					$this->db->where('Kd_Produk', $r->kd_produk);
					$this->db->update('ta_produk', $data);
					$count++;
				} else {

					// Insert Produk 

					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						'Harga'   	=> substr($r->Harga_HET, 0, -5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'UOM'           => $satuan,
						'Satuan'		=> $satuan,
						'Kd_Kategori'     => 'PROMO',
						'Safety_Stok'       => 0,
						'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => null,
						'Tgl_Update'    => null,
						'Url_Img'		=> $r->kd_produk . '.jpg',
					];

					$query  = $this->db->insert('ta_produk', $data);
					$notin++;
				}
			}

			$result['Msg']          = 'Proses Update Success. Total Data Yang Diupdate : ' . $count . ' Produk dan Total data yang diInput :' . $notin . ' Produk';
			$result['Status']       = true;
		} else {
			$result['Msg']          = 'Gagal Update Produk';
			$result['Status']       = false;
		}
		
		log_message('debug', "update_item_promo_ingco: " . $result['Msg']);
		echo json_encode($result);
	}

	public function updateItemPromoSmi()
	{
		$dataProduk = $this->m_tbl_produk_ascend->get_data_promo_smi();
		$data = array();
		$count = 0;
		$notin = 0;
		$numrow = 1;
		$satuan = '';
		if ($dataProduk) {
			foreach ($dataProduk->result() as $r) {

				if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 == null) {
					$satuan = $r->UOM;
				} else if ($r->UOM3 == null && $r->UOM2 == null && $r->UOM1 != null) {
					$satuan = $r->UOM1;
				} else if ($r->UOM3 == null && $r->UOM2 != null) {
					$satuan = $r->UOM2;
				}


				$Produk = $this->db->where('Kd_Produk', $r->kd_produk)->get('ta_produk')->result();
				if ($Produk != null) {

					//Update Produk


					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						'Harga'    		=> substr($r->Harga_HET, 0, -5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'UOM'           => $satuan,
						'Kd_Kategori'     => 'PROMO',
						'Satuan'		=> $satuan,
						// 'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						// 'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Update'    => date('Y-m-d H:i:s'),
						// 'Url_Img'		=> $r->kd_produk.'.jpg',
						// 'id_gerai'   	=> $id_gerai,
					];

					$this->db->where('Kd_Produk', $r->kd_produk);
					$this->db->update('ta_produk', $data);
					$count++;
				} else {

					// Insert Produk 

					$data = [
						'Nama' 			=> $r->nama_produk,
						'Kd_Produk'     => $r->kd_produk,
						'Harga'   	=> substr($r->Harga_HET, 0, -5),
						'Harga_6'    	=> substr($r->Harga_HET, 0, -5),
						'UOM'           => $satuan,
						'Satuan'		=> $satuan,
						'Kd_Kategori'     => 'PROMO',
						'Safety_Stok'       => 0,
						'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
						'Tgl_Input'     => date('Y-m-d H:i:s'),
						'User_Update'   => null,
						'Tgl_Update'    => null,
						'Url_Img'		=> $r->kd_produk . '.jpg',
					];

					$query  = $this->db->insert('ta_produk', $data);
					$notin++;
				}
			}

			$result['Msg']          = 'Proses Update Success. Total Data Yang Diupdate : ' . $count . ' Produk dan Total data yang diInput :' . $notin . ' Produk';
			$result['Status']       = true;
		} else {
			$result['Msg']          = 'Gagal Update Produk';
			$result['Status']       = false;
		}
		
		log_message('debug', "update_item_promo_smi: " . $result['Msg']);
		echo json_encode($result);
	}
}
