<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_pos');
		$this->load->model('m_customer');
		$this->load->model('m_user');
		$this->load->model('m_promo_new');
		$this->load->model('m_tbl_produk');
		$this->load->model('m_data_transaksi');
	}

	public function index()
	{
		$dataheader['judul']    = 'Poin Of Sales';
		$dataheader['css']      = 'css_transaksi.css'; // 
		$datafooter['js']       = 's_transaksi.js?v='. date('Y-m-d H:i:s'); //
		$dataheader['Data']     = addMenu();
		$data['Menu']           = isAksi($this->uri->segment(1));

		$data['Pembayaran']     = $this->db->where('Kd_Pembayaran !=', 4)->get('ref_pembayaran')->result_array();
		$data['Customer']       = $this->db->get('ta_customer')->result_array();
		$data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();
		$data['Bank']           = $this->db->get('ref_bank')->result_array();
		$data['PromoItem']      = $this->m_pos->getPromoItem();
		$data['Order']          = $this->m_pos->getOrder();
		$data['id_gerai']				= $this->session->userdata['logged_in']['id_gerai'];
		$data['Tipe']           = $this->db->get('ref_tipe')->result_array();
		// $data['warehouse']      = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();
		$data['warehouse'] = 	[['id' => 0, 'disc' => 0, 'nama_warehouse' => 'G-CITY HARDWARE']];

		// echo json_encode($data['warehouse']);

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_transaksi', $data);
		$this->load->view('templates/footer', $datafooter);
	}

	public function getDataStok()
	{
		$key = $this->input->post('key');

		$data = $this->m_pos->getProduk($key);
		echo json_encode($data);
	}

	public function getDataBonus()
	{
		$Harga = $this->input->post('Harga');

		$data = $this->m_pos->getPromoData($Harga);
		echo json_encode($data);
	}

	public function getDataPromoHET()
	{
		$data = $this->m_pos->getPromoDataHET();
		echo json_encode($data);
	}

	public function getData()
	{
		$Status = $this->input->post('Status');
		$data = $this->m_pos->getData($Status);
		echo json_encode($data);
	}

	public function getRincOrder()
	{
		$No     = $this->input->post('No');
		$No_Transaksi     = $this->input->post('No_Transaksi');
		$data   = $this->m_pos->getRincOrder($No);

		foreach ($data as $val) {
			$Sisa_Stok = $val['Stok_Masuk'] - $val['Stok_Keluar'];

			if ($Sisa_Stok > 0) {
				$Qty = $val['Qty'];
				$Total = $val['Harga_3'] * $Qty;

				$Produk = $this->db->where('Kd_Produk', $val['Kd_Produk'])->get('ta_produk')->result();
				// var_dump($Produk[0]->Kd_Produk);
				// die;
				$sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
				$params = array(
					'Kd_Produk' => $Produk[0]->Kd_Produk,
					'Kd_Kategori' => $Produk[0]->Kd_Kategori,
					'Merek' => $Produk[0]->Merek == null ? '' : $Produk[0]->Merek
				);
				$CekPromo = $this->db->query($sp, $params)->result();

				$Min_Bel = isset($CekPromo[0]->Min_Belanja) ? $CekPromo[0]->Min_Belanja : 0;
				$Pro_K = isset($CekPromo[0]->Diskon) ? $CekPromo[0]->Diskon : 0;

				$data = [
					'No_Transaksi'  => $No_Transaksi,
					'Kategori'      => 1,
					'Kd_Produk'     => $val['Kd_Produk'],
					'Qty'           => $val['Qty'],
					'Satuan'        => $Produk[0]->Satuan,
					'Harga'         => $val['Harga_3'],
					'Discount'      => 0,
					'Ppn'           => 0,
					'Tax_Service'   => 0,
					'Jumlah'        => $Total,
					'Catatan'       => $val['Catatan'],
					'Min_Belanja'   => $Min_Bel,
					'Diskon_Pk'     => $Pro_K,
					'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
					'Tgl_Input'     => date('Y-m-d H:i:s')
				];

				$CekBelanja = $this->db->where(['Kd_Produk' => $val['Kd_Produk'], 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

				if (!$CekBelanja) {
					$query = $this->m_pos->saveDetail($data);

					if ($query != true) {
						$result['Msg']       = $this->db->error();
						$result['Status']    = false;
						echo json_encode($result);
						die;
					}
					// $result['Msg']       = 'Kode Produk Sudah Terinput.';
					// $result['Status']    = false;
				}
			}
		}
		$result['Msg']       = 'Simpan Data Berhasil';
		$result['Status']    = true;
		echo json_encode($result);
	}

	public function getDataCetak()
	{
		$Id = $this->input->post('No_Transaksi');
		// $Id = 'INC/SI/G-AMP/211124/002';
		$data = $this->m_pos->getDataCetak($Id);
		echo json_encode($data);
	}

	public function cancelTransaksi()
	{
		$this->db->select('A.No_Retur, A.Source, B.No_Ref, B.Kd_Produk, B.Qty, B.Keterangan, A.Tgl_Retur');
		$this->db->from('ta_retur A');
		$this->db->join('ta_rinc_retur B', 'A.No_Retur = B.No_Retur', 'LEFT');
		$this->db->where('A.Source', '2');
		$this->db->where('B.No_Ref', $this->input->post('cariTrans'));
		$cekRetur = $this->db->get()->num_rows();

		if ($cekRetur > 0) {
			$result['Msg']       = 'Transaksi Sudah Memiliki Surat Retur.';
			$result['Status']    = false;
		} else {
			$data   = [
				'Status'        => 2,
				'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Update'    => date('Y-m-d H:i:s')
			];

			$where = ['No_Transaksi' => $this->input->post('cariTrans')];

			$query = $this->m_pos->editData($where, $data);

			if ($query == 0) {
				$result['Msg']       = 'Nomor Transaksi Tidak Ditemukan.';
				$result['Status']    = false;
			} else if ($query > 0) {
				$result['Msg']       = 'Cancel Transaction Successful';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error()['message'];
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	public function getKodeGerai()
	{
		$userID = $this->session->userdata['logged_in']['Id_User'];
		$getCodeGerai = $this->m_pos->getGerai($userID);

		echo json_encode($getCodeGerai);
	}

	public function getNoTransaksi()
	{
		$Perusahaan  = $this->db->get('ref_perusahaan')->result_array();
		$Tahun    = date('Y');
		$Bulan    = date('m');
		$userID = $this->session->userdata['logged_in']['Id_User'];
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		$getCodeGerai = $this->m_pos->getGerai($userID);
		// $this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
		// $this->db->where('MONTH(Tgl_Transaksi)', $Bulan);

		$all_transaction = $this->db->where('Status !=', 0)->where('id_gerai', $id_gerai)->get('ta_transaksi')->num_rows();
		// $all_transaction_sp = $this->db->where('Status !=', 0)->get('ta_transaksi_sp')->num_rows();
		// $getCodeGerai = $this->db->select('B.kd_gerai')->from('ap_user A')->join('tb_gerai B', 'A.id_Gerai = B.id_gerai')->where('A.id_User',$userID);
		//        $transaction = str_pad(($all_transaction + $all_transaction_sp + 1), 4, '0', STR_PAD_LEFT);
		$transaction = str_pad(($all_transaction + 1), 3, '0', STR_PAD_LEFT);
		//        $Kd_Perusahaan = str_pad(($Perusahaan[0]['Id']), 2, '0', STR_PAD_LEFT);

		//        $Transaksi_Ke = $Kd_Perusahaan . '-' . date('y') . date('m') . $transaction;

		$Transaksi_Ke = 'INC/SI/' . $getCodeGerai . '/' . date('y') . date('m') . date('d') . '/' . $transaction;
		// echo $Transaksi_Ke;
		// return false;
		$n = 10;
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$randomString = '';

		for ($i = 0; $i < $n; $i++) {
			$index = rand(0, strlen($characters) - 1);
			$randomString .= $characters[$index];
		}

		$dataTransaksi = $this->db->get_where('ta_transaksi', ['No_Transaksi' => $randomString])->row_array();

		// Hapus Temp Transaksi
		if ($dataTransaksi) {

			$this->db->where('No_Transaksi', $randomString);
			$this->db->delete('ta_transaksi');
		} else {
			$data   = [
				'No_Transaksi'  => $randomString,
				'Tgl_Transaksi' => DATE('Y-m-d'),
				'id_gerai'		=> $id_gerai,
				'Id_Customer'   => null,
				'Kode_Bank'     => null,
				'No_Order'      => null,
				'Status'        => 0,
				'Nominal_Voc'   => 0,
				'Id_Karyawan'   => null,
				'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Input'     => date('Y-m-d H:i:s')
			];
			// var_dump($data);

			$query = $this->m_pos->saveData($data);

			if ($query == true) {
				$result['No_Transaksi']  = $randomString;
				$result['Status']    = true;
				echo json_encode($result);
				die;
			} else {
				$result['Msg']       = $this->db->error()['message'];
				$result['Status']    = false;
				echo json_encode($result);
				die;
			}
		}
	}

	public function deleteTransaksi()
	{


		$no_transaksi = $this->input->post('no_transaksi');
		$Produk = $this->db->where('No_Transaksi', $no_transaksi)->get('ta_transaksi')->result();
		// if($Produk){}
		$status = $Produk[0]->Status;
		if ($status != 0) {
			$result['Msg'] = 'No Transaksi sudah digunakan';
			$result['Status'] = false;
			echo json_encode($result);
			die;
		} else {
			$this->db->where('No_Transaksi', $no_transaksi);
			$query = $this->db->delete('ta_rinc_transaksi');
			if ($query) {
				$result['Msg'] = 'Cancel Transaksi Success';
				$result['Status'] = true;
				echo json_encode($result);
				die;
			} else {
				$result['Msg'] = 'Error..Silahkan Hubungi Admin';
				$result['Status'] = true;
				echo json_encode($result);
				die;
			}
		}
	}

	public function getDataTransaksi()
	{
		$this->db->select('A.No_Transaksi, A.Tgl_Transaksi, B.Nama AS Nama_Costumer, C.Nama_Karyawan, D.Nama_Pembayaran');
		$this->db->from('ta_transaksi A');
		$this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
		$this->db->join('ta_karyawan C', 'A.Id_Karyawan = C.Id_Karyawan', 'LEFT');
		$this->db->join('ref_pembayaran D', 'A.Kd_Pembayaran = D.Kd_Pembayaran', 'LEFT');
		$this->db->where('A.Status', 1);
		$this->db->where('A.id_gerai', $this->session->userdata['logged_in']['id_gerai']);
		$data = $this->db->get()->result_array();

		echo json_encode($data);
	}

	public function CekNoTransaksi()
	{
		$key = $this->input->post('key');
		// $key = 'INC/SI/G-AMP/211125/003';

		$this->db->select('A.No_Transaksi, A.No_Ref, A.Ket_Voc, A.Kd_Pembayaran, A.Kode_Bank, A.Nominal_Bayar, A.Nominal_Voc, SUM(B.Jumlah) AS Jumlah, SUM(B.Harga * B.Qty) AS JumlahKotor, A.diskon_het, A.nominal_voucher');
		$this->db->from('ta_transaksi A');
		$this->db->join('ta_rinc_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
		$this->db->like('A.No_Transaksi', $key);
		$this->db->limit('7', '0');
		$this->db->order_by('A.No_Transaksi', 'DESC');
		$this->db->group_by('A.No_Transaksi, A.Kd_Pembayaran, A.Kode_Bank, A.Nominal_Bayar, A.Nominal_Voc, A.Ket_Voc, A.No_Ref, A.nominal_voucher, A.diskon_het');
		$Data = $this->db->get()->result_array();

		echo json_encode($Data);
	}

	// Simpan Data
	public function saveData()
	{

		$Perusahaan  = $this->db->get('ref_perusahaan')->result_array();
		$Tahun    = date('Y');
		$Bulan    = date('m');
		$userID = $this->session->userdata['logged_in']['Id_User'];
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		$getCodeGerai = $this->m_pos->getGerai($userID);
		$this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
		$this->db->where('MONTH(Tgl_Transaksi)', $Bulan);
		// $all_transaction = $this->db->where('Status !=', 0)->get('ta_transaksi')->num_rows();
		$all_transaction = $this->db->where('Status !=', 0)->where('id_gerai', $id_gerai)->get('ta_transaksi')->num_rows();
		$transaction = str_pad(($all_transaction + 1), 3, '0', STR_PAD_LEFT);
		$Transaksi_Ke = 'CH/' . $getCodeGerai . '/' . date('y') . date('m') . date('d') . '/' . $transaction;
		$this->form_validation->set_rules('No_Transaksi', 'No_Transaksi', 'required');
		$this->form_validation->set_rules('Tgl_Transaksi', 'Tgl_Transaksi', 'required');
		$this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');
		$this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');
		// echo $Transaksi_Ke;
		// return false;

		$No_Transaksi = $this->input->post('No_Transaksi');
		// echo $No_Transaksi;
		// return false;
		$Produk = $this->db->where('No_Transaksi', $No_Transaksi)->get('ta_transaksi')->result();
		// $status = $Produk[0]->Status;
		$id = $Produk[0]->id;

		// $generateNT = $this->m_pos->editTransaksi($Transaksi_Ke, $id);




		// if($status == 1){
		// 	$result['Msg']       = 'Error .. Nomor Invoice Sudah digunakan';
		//     $result['Status']    = false;
		// 	echo json_encode($result);
		// 	die;
		// }

		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			// $result['Status']    = true;
			// $result['No transaksi'] = $No_Transaksi;
			// $result['cust']			= htmlspecialchars($this->input->post('Id_Customer'));
			$data   = [
				'No_Transaksi'	=> $Transaksi_Ke,
				'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
				'No_Order'      => htmlspecialchars($this->input->post('Sales_Order')),
				'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
				'Status'        => 1,
				'Nominal_Voc'   => 0,
				'diskon_het'	=> htmlspecialchars($this->input->post('Dis_het')),
				'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Update'    => date('Y-m-d H:i:s')
			];

			$data2 = [
				'No_transaksi' => $Transaksi_Ke
			];
			$where2 = ['No_transaksi' => $No_Transaksi];
			$where = ['id' => $id];

			$query = $this->m_pos->editData($where, $data);

			$query2 = $this->m_pos->editDetail($where2, $data2);

			if ($query == true) {
				$result['Msg']       = 'Simpan Data Berhasil';
				$result['Status']    = true;
				$result['No_Transaksi'] = $Transaksi_Ke;
			} else {
				$result['Msg']       = 'Fatal error.';
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	private function cekStok($Kd_Produk)
	{
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		$Stok = $this->db->get_where('Tbl_Stok()', ['Kd_Produk' => $Kd_Produk])->row_array();
		$Sisa_Stok = $Stok['Sisa_Stok'];

		if ($Stok) {
			if ($Sisa_Stok <= 0) {
				return false;
			} else {
				return $Sisa_Stok;
			}
		} else {
			return false;
		}
	}

	public function saveRinc()
	{
		$No_Transaksi = $this->input->post('No_Transaksi');
		$Kd_Produk = $this->input->post('Kd_Produk');
		$warehouse = $this->input->post('warehouse');
		$datadiskon = $this->input->post('datadiskon');
		$Produk = $this->db->where('Kd_Produk', $Kd_Produk)->get('ta_produk')->result();
		$setting = $this->db->get_where('ta_setting', ['Id' => 6])->row_array();
		$default_Harga = 'Harga_' . $setting['Nilai'];



		$transaksi = $this->db->where('No_Transaksi', $No_Transaksi)->get('ta_transaksi')->result();
		$status = $transaksi[0]->Status;
		if ($status == 1) {
			$result['Msg']       = 'Error .. Nomor Invoice Sudah digunakan';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$CekStok = $this->cekStok($Kd_Produk);

		if ($CekStok == false) {
			$result['Msg']       = 'Stok Tidak Cukup';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
		$params = array(
			'Kd_Produk' => $Produk[0]->Kd_Produk,
			'Kd_Kategori' => $Produk[0]->Kd_Kategori,
			'Merek' => $Produk[0]->Merek == null ? '' : $Produk[0]->Merek
		);
		$CekPromo = $this->db->query($sp, $params)->result();

		$Min_Bel = isset($CekPromo[0]->Min_Belanja) ? $CekPromo[0]->Min_Belanja : 0;
		$Pro_K = isset($CekPromo[0]->Diskon) ? $CekPromo[0]->Diskon : 0;

		// Modified Promo Feature 1.0
		$promo = $this->m_promo_new->getDiskonPromo($Produk[0]->Kd_Produk, 1);
		//

		if ($datadiskon != 0) {
			$Harga = $Produk[0]->$default_Harga;
			$Diskon = ($Harga * $datadiskon) / 100;
			$Total = $Harga - $Diskon;
			$disc = $datadiskon;
		} else {
			// $Harga = $Produk[0]->$default_Harga;
			// $Diskon = ($Harga * $Produk[0]->Diskon) / 100;
			// $Total = $Harga - $Diskon;
			// $disc = $Produk[0]->Diskon;

			// Modified Promo Feature 1.0
			// echo json_encode($promo);
			$Harga = $Produk[0]->$default_Harga;
			$Total = $Harga * 1;
			$disc = $Produk[0]->Diskon === 0 || $Produk[0]->Diskon === null ? 0 : $Produk[0]->Diskon;
			$Total -= ($Total * $disc) / 100;
			foreach ($promo->diskons as $key => $el) {
				$temp_disc = ($Total * $el) / 100;
				$Total -= $temp_disc;

				if ($disc === null || $disc === 0) {
					$disc = $el;
				} else {
					if ($disc === '') {
						$disc = $el;
					} else {
						$disc .= '+' . $el;
					}
				}
			}
			//
		}

		// Check Item Can't get Disc Store
		$check_detail_items_no_disc_store = $this->m_data_transaksi->cekItemNoGetDiscStore($No_Transaksi);
		$item_get_disc_store = $this->m_tbl_produk->item_can_get_disc_store($Kd_Produk);

		if (count($this->m_data_transaksi->getDataDetail($No_Transaksi)) >= 1) {
			if (($check_detail_items_no_disc_store && $item_get_disc_store) || (!$check_detail_items_no_disc_store && !$item_get_disc_store)) {
				$result['Msg']       = 'Special Item Harus Nota Tersendiri';
				$result['Status']    = false;
				echo json_encode($result);
				die;
			}
		}

		$data_rinc   = [
			'No_Transaksi'  => $No_Transaksi,
			'Kd_Produk'     => $Kd_Produk,
			'Qty'           => 1,
			'Kategori'      => 1, //Produk
			'id_warehouse'	=> $warehouse,
			'Satuan'        => $Produk[0]->Satuan,
			'Harga_Beli'    => $Produk[0]->Harga,
			'type'    		=> $Produk[0]->Tipe,
			'Harga'         => $Harga,
			// 'Discount'     => $disc,
			// Modified Promo Feature 1.0
			'Discount2'     => $disc,
			//
			'Jumlah'        => $Total,
			'Min_Belanja'   => $Min_Bel,
			'Diskon_Pk'     => $Pro_K,
			'Ppn'           => 0,
			'Tax_Service'   => 0,
			'Catatan'       => '',
			'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Input'     => date('Y-m-d H:i:s')
		];

		$CekBelanja = $this->db->where(['Kd_Produk' => $Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

		if ($CekBelanja) {
			$result['Msg']       = 'Kode Produk Sudah Terinput.';
			$result['Status']    = false;
		} else {
			$query = $this->m_pos->saveDetail($data_rinc);

			if ($query == true) {
				// Modified Promo Feature 1.0
				$result['promo']	 = $promo;
				$result['item_code'] = $Kd_Produk;
				//
				$result['Msg']       = 'Simpan Data Berhasil';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error();
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	public function saveRinc2()
	{
		$No_Transaksi = $this->input->post('No_Transaksi');
		$Kd_Produk = $this->input->post('Kd_Produk');

		$Paket = $this->db->get_where('ta_paket', ['Kd_Paket' => $Kd_Produk])->row_array();
		$List_Paket = $this->db->get_where('ta_rinc_paket', ['Id_Paket' => $Paket['Id']])->result_array();
		$Message = '';

		foreach ($List_Paket as $List) {
			$CekStok = $this->cekStok($List['Kd_Produk']);

			if ($CekStok == false) {
				$Message .= 'Tidak Ada Sisa Stok Untuk Kode Produk : ' . $List['Kd_Produk'] . '.<br>';
			} else {
				if ($CekStok - $List['Qty'] <= 0) {
					$Message .= 'Stok untuk Kode Produk : ' . $List['Kd_Produk'] . ' Tidak Cukup.<br>';
				}
			}
		}

		if ($Message != '') {
			$result['Msg']       = $Message;
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$Min_Bel = 0;
		$Pro_K = 0;

		$Harga = $Paket['Harga_Jual'];

		$data_rinc   = [
			'No_Transaksi'  => $No_Transaksi,
			'Kd_Produk'     => $Kd_Produk,
			'Qty'           => 1,
			'Kategori'      => 2, //Paket
			'Satuan'        => 'Paket',
			'Harga_Beli'    => 0,
			'Harga'         => $Harga,
			'Discount'      => 0,
			'Jumlah'        => $Harga,
			'Min_Belanja'   => $Min_Bel,
			'Diskon_Pk'     => $Pro_K,
			'Ppn'           => 0,
			'Tax_Service'   => 0,
			'Catatan'       => '',
			'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Input'     => date('Y-m-d H:i:s')
		];

		$CekBelanja = $this->db->where(['Kd_Produk' => $Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

		if ($CekBelanja) {
			$result['Msg']       = 'Kode Produk Sudah Terinput.';
			$result['Status']    = false;
		} else {
			$query = $this->m_pos->saveDetail($data_rinc);

			if ($query == true) {
				$result['Msg']       = 'Simpan Data Berhasil';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error();
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	public function saveRincBonus()
	{
		$No_Transaksi = $this->input->post('No_Transaksi');
		$Kd_Produk = $this->input->post('Kd_Produk');
		$warehouse = $this->input->post('warehouse');
		$Produk = $this->db->where('Kd_Produk', $Kd_Produk)->get('ta_produk')->result();
		$setting = $this->db->get_where('ta_setting', ['Id' => 6])->row_array();
		$default_Harga = 'Harga_' . $setting['Nilai'];

		$CekStok = $this->cekStok($Kd_Produk);

		if ($CekStok == false) {
			$result['Msg']       = 'Stok Tidak Cukup';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
		$params = array(
			'Kd_Produk' => $Produk[0]->Kd_Produk,
			'Kd_Kategori' => $Produk[0]->Kd_Kategori,
			'Merek' => $Produk[0]->Merek == null ? '' : $Produk[0]->Merek
		);
		$CekPromo = $this->db->query($sp, $params)->result();

		$Min_Bel = isset($CekPromo[0]->Min_Belanja) ? $CekPromo[0]->Min_Belanja : 0;
		$Pro_K = isset($CekPromo[0]->Diskon) ? $CekPromo[0]->Diskon : 0;

		$Harga = $Produk[0]->$default_Harga;
		$Diskon = ($Harga * $Produk[0]->Diskon) / 100;
		$Total = $Harga - $Diskon;

		$data_rinc   = [
			'No_Transaksi'  => $No_Transaksi,
			'Kd_Produk'     => $Kd_Produk,
			'Qty'           => 1,
			'Kategori'      => 1, //Produk
			'id_warehouse'	=> $warehouse,
			'Satuan'        => $Produk[0]->Satuan,
			'Harga_Beli'    => $Produk[0]->Harga,
			'Harga'         => $Harga,
			'Discount'      => 100,
			'Discount2'      => 100,
			'Jumlah'        => 0,
			'Min_Belanja'   => $Min_Bel,
			'Diskon_Pk'     => $Pro_K,
			'Ppn'           => 0,
			'Tax_Service'   => 0,
			'Catatan'       => '',
			'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Input'     => date('Y-m-d H:i:s')
		];

		$CekBelanja = $this->db->where(['Kd_Produk' => $Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

		if ($CekBelanja) {
			$result['Msg']       = 'Kode Produk Sudah Terinput.';
			$result['Status']    = false;
		} else {
			$query = $this->m_pos->saveDetail($data_rinc);

			if ($query == true) {
				$result['Msg']       = 'Simpan Data Berhasil';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error();
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	public function saveRincBarcode()
	{
		$No_Transaksi = $this->input->post('No_Transaksi');
		$Barcode = $this->input->post('Barcode');
		$Produk = $this->db->where('Barcode', $Barcode)->get('ta_produk')->result();

		if (!$Produk) {
			$result['Msg']       = 'Data Barcode Tidak Ditemukan.';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$setting = $this->db->get_where('ta_setting', ['Id' => 6])->row_array();
		$default_Harga = 'Harga_' . $setting['Nilai'];
		$CekStok = $this->cekStok($Produk[0]->Kd_Produk);

		if ($CekStok == false) {
			$result['Msg']       = 'Stok Tidak Cukup';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		$sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
		$params = array(
			'Kd_Produk' => $Produk[0]->Kd_Produk,
			'Kd_Kategori' => $Produk[0]->Kd_Kategori,
			'Merek' => $Produk[0]->Merek == null ? '' : $Produk[0]->Merek
		);
		$CekPromo = $this->db->query($sp, $params)->result();
		$Min_Bel = isset($CekPromo[0]->Min_Belanja) ? $CekPromo[0]->Min_Belanja : 0;
		$Pro_K = isset($CekPromo[0]->Diskon) ? $CekPromo[0]->Diskon : 0;

		$Harga = $Produk[0]->$default_Harga;
		$Diskon = ($Harga * $Produk[0]->Diskon) / 100;
		$Total = $Harga - $Diskon;

		$data_rinc   = [
			'No_Transaksi'  => $No_Transaksi,
			'Kd_Produk'     => $Produk[0]->Kd_Produk,
			'Qty'           => 1,
			'Kategori'      => 1, //Produk
			'Satuan'        => $Produk[0]->Satuan,
			'Harga_Beli'    => $Produk[0]->Harga,
			'Harga'         => $Harga,
			'Discount'      => $Produk[0]->Diskon,
			'Jumlah'        => $Total,
			'Min_Belanja'   => $Min_Bel,
			'Diskon_Pk'     => $Pro_K,
			'Ppn'           => 0,
			'Tax_Service'   => 0,
			'Catatan'       => '',
			'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Input'     => date('Y-m-d H:i:s')
		];

		$CekBelanja = $this->db->where(['Kd_Produk' => $Produk[0]->Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

		if ($CekBelanja) {
			$result['Msg']       = 'Kode Produk Sudah Terinput.';
			$result['Status']    = false;
		} else {
			$query = $this->m_pos->saveDetail($data_rinc);

			if ($query == true) {
				$result['Msg']       = 'Simpan Data Berhasil';
				$result['Status']    = true;
			} else {
				$result['Msg']       = $this->db->error();
				$result['Status']    = false;
			}
		}

		echo json_encode($result);
	}

	public function updateRinc()
	{

		$arr = $this->input->post('Data');

		$Id = $arr[0]['Id'];
		$No_Transaksi = $arr[0]['No_Transaksi'];

		$Produk = $this->db->where('No_Transaksi', $No_Transaksi)->get('ta_transaksi')->result();
		$status = $Produk[0]->Status;
		if ($status == 1) {
			$result['Msg']       = 'Error .. Nomor Invoice Sudah digunakan';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}

		// Get Item
		$this->db->where('Id', $Id);
		$item = $this->db->get('ta_rinc_transaksi')->row();
		//

		// Cek Stok
		$cekStok = $this->cekStok($item->Kd_Produk, $item->id_warehouse);
		$stok = $cekStok ? $cekStok : 0;
		if ($arr[0]['Qty'] > $stok) {
			$result['Msg']       = 'Stok tidak cukup..! (Stok: ' . $stok . ')';
			$result['Status']    = false;
			$result['error'] = 'stock is not enough';
			$result['stock'] = $stok;
			echo json_encode($result);
			die;
		}
		//

		// Modified Promo Feature 1.0
		$promo = $this->m_promo_new->getDiskonPromo($item->Kd_Produk, $arr[0]['Qty']);
		$product = $this->m_tbl_produk->getProdukByItemCode($item->Kd_Produk);
		$qty = $arr[0]['Qty'];
		$Harga =  $arr[0]['Harga'];
		$Total = $Harga * $qty;
		$disc = $product->Diskon === 0 || $product->Diskon === null ? 0 : $product->Diskon;
		$Total = $Total - ($Total * $disc / 100);
		foreach ($promo->diskons as $key => $el) {
			$temp_disc = ($Total * $el) / 100;
			$Total -= $temp_disc;

			if ($disc === null || $disc === 0) {
				$disc = $el;
			} else {
				if ($disc === '') {
					$disc = $el;
				} else {
					$disc .= '+' . $el;
				}
			}
		}

		$data2   = [
			'Qty'           => $qty,
			'Harga'         => $Harga,
			// Modified Promo Feature 1.0
			'Discount2'      => $disc,
			//
			'Jumlah'        => $Total,
			'Catatan'       => $arr[0]['Catatan'],
			'User_Update'    => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Update'     => date('Y-m-d H:i:s')
		];
		//

		// $data2   = [
		// 	'Qty'           => $arr[0]['Qty'],
		// 	'Harga'         => $arr[0]['Harga'],
		// 	'Discount'      => $arr[0]['Diskon'],
		// 	'Jumlah'        => $arr[0]['Jumlah'],
		// 	'Catatan'       => $arr[0]['Catatan'],
		// 	'User_Update'    => $this->session->userdata['logged_in']['Id_User'],
		// 	'Tgl_Update'     => date('Y-m-d H:i:s')
		// ];

		$where = ['No_Transaksi' => $No_Transaksi, 'Id' => $Id];

		$Update = $this->m_pos->editDetail($where, $data2);

		if ($Update == true) {

			// Modified Promo Feature 1.0
			$items = $this->m_pos->getItems([
				'No_Transaksi'		=> $No_Transaksi,
				'Discount2'			=> 100
			], $item->Kd_Produk);
			if (count($items)) {
				foreach ($items as $key => $el) {
					$this->db->delete('ta_rinc_transaksi', ['Id' => $el->Id]);
				}
			}
			//

			$result['Msg']       = 'Update Data Berhasil';
			$result['Status']    = true;

			// Modified Promo Feature 1.0
			$item_code = $this->db->get_where('ta_rinc_transaksi', ['Id' => $Id])->row()->Kd_Produk;
			$result['promo']	 = $promo;
			$result['item_code'] = $item_code;
			//

		} else {
			$result['Msg']       = 'Fatal error.';
			$result['Status']    = false;
		}
		echo json_encode($result);
	}

	public function loadList()
	{
		$No_Transaksi = $this->input->post('No_Transaksi');


		$sp = "[dbo].[SP_LoadList] ?";
		$params = array(
			'No_Transaksi' => $No_Transaksi
		);

		$Data = $this->db->query($sp, $params)->result();

		echo json_encode($Data);
	}

	public function cancelData()
	{
		$array = $this->input->post('array');

		foreach ($array as $key) {
			$query  = $this->m_pos->cancelData($key);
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

	public function deleteRinc()
	{
		$Kd_Produk = $this->input->post('Kd_Produk');
		$Id = $this->input->post('Id');
		$No_Transaksi = $this->input->post('no_transaksi');
		$Produk = $this->db->where('No_Transaksi', $No_Transaksi)->get('ta_transaksi')->result();
		$status = $Produk[0]->Status;
		if ($status == 1) {
			$result['Msg']       = 'Error .. Nomor Invoice Sudah digunakan';
			$result['Status']    = false;
			echo json_encode($result);
			die;
		}


		$query  = $this->m_pos->deleteRinc($Kd_Produk, $Id);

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
			$KodeAwal = $this->db->get('ta_pos')->row('No_Terima');
			if ($Kode == $KodeAwal) {
				$result['Msg']      = '';
				$result['Status']   = false;
				echo json_encode($result);
				die;
			} else {
				$query = $this->m_pos->cekKode($Kode);
			}
		} else {
			$query = $this->m_pos->cekKode($Kode);
		}

		if ($query > 0) {
			$result['Msg']      = 'Kode pos Sudah Digunakan';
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
		if ($this->input->post('Kd_Produk') !== null) {
			$leng_arr = count($this->input->post('Kd_Produk'));
			for ($i = 0; $i < $leng_arr; $i++) {

				$Harga      = str_replace('.', '', $this->input->post('Harga')[$i]);
				$Jumlah     = str_replace('.', '', $this->input->post('Jumlah')[$i]);

				$data2   = [
					'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
					'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')[$i]),
					'Qty'           => htmlspecialchars($this->input->post('Qty')[$i]),
					'Satuan'        => htmlspecialchars($this->input->post('Satuan')[$i]),
					'Harga'         => $Harga,
					'Discount'      => htmlspecialchars($this->input->post('Discount')[$i]),
					'Jumlah'        => $Jumlah,
					'Catatan'       => htmlspecialchars($this->input->post('Catatan')[$i]),
					'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
					'Tgl_Input'     => date('Y-m-d H:i:s')
				];


				$query = $this->m_pos->saveDetail($data2);

				if ($query != true) {
					$result['Msg']       = $this->db->error()['message'];
					$result['Status']    = false;
					echo json_encode($result);
					die;
				}
			}

			if ($query == true) {
				$result['Msg']       = 'Save Success';
				$result['Status']    = true;
			}
		} else {
			$result['Msg']       = 'No Item';
			$result['Status']    = false;
		}
		echo json_encode($result);
	}

	// Simpan Perubahan Data
	public function editDetail()
	{

		$this->form_validation->set_rules('Id_2', 'Id_2', 'required');
		$this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
		$this->form_validation->set_rules('Qty', 'Qty', 'required');
		$this->form_validation->set_rules('Satuan', 'Satuan', 'required');
		$this->form_validation->set_rules('Jumlah', 'Jumlah', 'required');

		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			$Jumlah     = str_replace('.', '', $this->input->post('Jumlah'));
			$Tax        = str_replace('.', '', $this->input->post('Tax_Service'));
			$Ppn        = str_replace('.', '', $this->input->post('Ppn'));

			$data   = [
				'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
				'Qty'           => htmlspecialchars($this->input->post('Qty')),
				'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
				'Harga'         => htmlspecialchars($this->input->post('Harga')),
				'Discount'      => htmlspecialchars($this->input->post('Discount')),
				'Ppn'           => $Ppn,
				'Tax_Service'   => $Tax,
				'Jumlah'        => $Jumlah,
				'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
				'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Update'    => date('Y-m-d H:i:s')
			];

			$where = ['Id' => $this->input->post('Id_2')];

			$query = $this->m_pos->editDetail($where, $data);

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

	public function CekPromo()
	{
		$Kd_Produk = $this->input->post('Kd_Produk');

		$Produk = $this->db->where('Kd_Produk', $Kd_Produk)->get('Ta_Produk')->result();

		$sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
		$params = array(
			'Kd_Produk' => $Produk[0]->Kd_Produk,
			'Kd_Kategori' => $Produk[0]->Kd_Kategori,
			'Merek' => $Produk[0]->Merek == null ? '' : $Produk[0]->Merek
		);
		$CekPromo = $this->db->query($sp, $params)->result_array();

		echo json_encode($CekPromo);
	}

	public function struk1()
	{
		set_time_limit(0);
		ini_set('memory_limit', '-1');

		$Bayar = str_replace('.', '', $this->input->post('Bayar'));
		$Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
		$data = [
			'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
			'Nominal_Bayar' => $Bayar,
			'Nominal_Voc'   => $Voucher,
			'Ket_Voc'       => $this->input->post('Ket_Voc'),
			'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
			'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
			'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref'),
			'Keterangan'	=> $this->input->post('remark')
		];
		$where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
		$query = $this->m_pos->editData($where, $data);

		$this->load->library('crystalreport', array('file' => 'StrukType_1_76mm'));
		$this->crystalreport->ClearData();
		$this->crystalreport->SetConnectionTable(1);
		$this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
		$this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
		$this->crystalreport->SetParameterField(3, (int) $Bayar);
		$this->crystalreport->CollectReport();

		$this->crystalreport->generateReport('Struk.pdf', '31'); // "Nama File", "Format Report"
	}

	public function struk2()
	{
		set_time_limit(0);
		ini_set('memory_limit', '-1');

		$Bayar = str_replace('.', '', $this->input->post('Bayar'));
		$Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
		$data = [
			'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
			'Nominal_Bayar' => $Bayar,
			'Nominal_Voc'   => $Voucher,
			'Ket_Voc'       => $this->input->post('Ket_Voc'),
			'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
			'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
			'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref'),
			'Keterangan'	=> $this->input->post('remark')
		];
		$where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
		$query = $this->m_pos->editData($where, $data);

		$this->load->library('crystalreport', array('file' => 'StrukType_2_76mm'));
		$this->crystalreport->ClearData();
		$this->crystalreport->SetConnectionTable(1);
		$this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
		$this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
		$this->crystalreport->SetParameterField(3, (int) $Bayar);
		$this->crystalreport->CollectReport();

		$this->crystalreport->generateReport('Struk.pdf', '31');
	}

	public function struk3()
	{
		set_time_limit(0);
		ini_set('memory_limit', '-1');

		$Bayar = str_replace('.', '', $this->input->post('Bayar'));
		$Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
		$data = [
			'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
			'Nominal_Bayar' => $Bayar,
			'Nominal_Voc'   => $Voucher,
			'Ket_Voc'       => $this->input->post('Ket_Voc'),
			'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
			'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
			'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref'),
			'Keterangan'	=> $this->input->post('remark')
		];
		$where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
		$query = $this->m_pos->editData($where, $data);

		$this->load->library('crystalreport', array('file' => 'Invoice'));
		$this->crystalreport->ClearData();
		$this->crystalreport->SetConnectionTable(1);
		$this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
		$this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
		$this->crystalreport->CollectReport();

		$this->crystalreport->generateReport('Struk80mm.pdf', '31');
	}


	// public function cekNoVoucher()
	// {

	// 	$no_voucher = $this->input->post('nomor_voucher');
	// 	// $no_voucher ='VC1811214522';
	// 	$cekno_voucher = $this->db->get_where('ta_voucher', ['no_voucher' => $no_voucher])->row_array();
	// 	$today = date('Y-m-d');
	// 	// echo $today;
	// 	// return false;
	// 	if ($cekno_voucher) {
	// 		// $cek_tersedia= $this->db->get_where('ta_transaksi', ['no_voucher' => $no_voucher])->row_array();
	// 		// 	if($cek_tersedia){
	// 		// 		$result['status'] = 0;
	// 		// 		$result['Msg'] = 'Maaf Voucher Sudah pernah digunakan';
	// 		// 	}else{
	// 		// 		if($cekno_voucher['Status'] == 1){
	// 		// 			$cek_berlaku = $this->m_pos->cekBerlaku($no_voucher, $today);
	// 		// 			if($cek_berlaku){
	// 		// 				foreach ($cek_berlaku as $voc){
	// 		// 					$result['nominal'] = $voc['nominal'];
	// 		// 					$result['sumber'] = $voc['Sumber'];
	// 		// 				}
	// 		// 				$result['status'] = 1;
	// 		// 				$result['Msg'] = 'Voucher Sukses digunakan';
	// 		// 			}else{
	// 		// 				$result['status'] = 0;
	// 		// 				$result['Msg'] = 'Masa Berlaku Voucher tidak Valid';
	// 		// 			}
	// 		// 		}else{
	// 		// 			$result['status'] = 0;
	// 		// 			$result['Msg'] = 'Maaf Voucher Tidak Aktif';
	// 		// 		}
	// 		// 	}	

	// 		if ($cekno_voucher['Status'] == 1) {
	// 			$cek_berlaku = $this->m_pos->cekBerlaku($no_voucher, $today);
	// 			if ($cek_berlaku) {
	// 				foreach ($cek_berlaku as $voc) {
	// 					$result['nominal'] = $voc['nominal'];
	// 					$result['sumber'] = $voc['Sumber'];
	// 					$result['jenis_nominal'] = $voc['jenis_nominal'];
	// 				}
	// 				$result['status'] = 1;
	// 				$result['Msg'] = 'Voucher Sukses digunakan';
	// 			} else {
	// 				$result['status'] = 0;
	// 				$result['Msg'] = 'Masa Berlaku Voucher tidak Valid';
	// 			}
	// 		} else {
	// 			$result['status'] = 0;
	// 			$result['Msg'] = 'Maaf Voucher Tidak Aktif';
	// 		}
	// 	} else {
	// 		$result['status'] = 0;
	// 		$result['Msg'] = 'Maaf Voucher Tidak ditemukan';
	// 	}

	// 	echo json_encode($result);
	// }

	public function cekNoVoucher()
	{

		$no_voucher = $this->input->post('nomor_voucher');
		$customer_id = $this->input->post('customer_id');
		// $no_voucher ='VC1811214522';
		$cekno_voucher = $this->db->get_where('ta_voucher', ['no_voucher' => $no_voucher])->row_array();
		$today = date('Y-m-d h:i:s');
		// echo $today;
		// return false;
		if ($cekno_voucher) {
			$cek_tersedia = $this->db->get_where('ta_transaksi', ['no_voucher' => $no_voucher, 'Status' => 1])->row_array();
			if ($cek_tersedia && $cekno_voucher['is_single_use'] == 1) {
				$result['status'] = 0;
				$result['Msg'] = 'Maaf Voucher Sudah pernah digunakan';
			} else {
				if ($cekno_voucher['Status'] == 1 &&  $cekno_voucher['jenis_voucher'] == 'publik') {
					$cek_berlaku = $this->m_pos->cekBerlaku($no_voucher, $today);
					if ($cek_berlaku) {
						foreach ($cek_berlaku as $voc) {
							$result['nominal'] = $voc['nominal'];
							$result['sumber'] = $voc['Sumber'];
							$result['jenis_nominal'] = $voc['jenis_nominal'];
							$result['no_voucher'] = $voc['no_voucher'];
						}
						$result['status'] = 1;
						$result['Msg'] = 'Voucher Sukses digunakan';
					} else {
						$result['status'] = 0;
						$result['Msg'] = 'Masa Berlaku Voucher tidak Valid';
					}
				} else if ($cekno_voucher['Status'] == 1 &&  $cekno_voucher['jenis_voucher']  == 'khusus') {
					if ($cekno_voucher['Customer_Id']  !== null && $cekno_voucher['Customer_Id'] == $customer_id) {
						// echo json_encode($customer_id);
						$cek_berlaku = $this->m_pos->cekBerlaku($no_voucher, $today);
						// echo json_encode([$today, $cek_berlaku]);
						if ($cek_berlaku) {
							foreach ($cek_berlaku as $voc) {
								$result['nominal'] = $voc['nominal'];
								$result['sumber'] = $voc['Sumber'];
								$result['jenis_nominal'] = $voc['jenis_nominal'];
								$result['no_voucher'] = $voc['no_voucher'];
							}
							$result['status'] = 1;
							$result['Msg'] = 'Voucher Sukses digunakan';
						} else {
							$result['status'] = 0;
							$result['Msg'] = 'Masa Berlaku Voucher tidak Valid';
						}
					} else {
						$result['status'] = 0;
						$result['Msg'] = 'Voucher Telah di Klaim Customer Lain';
					}
					// $cek_berlaku = $this->m_pos->cekBerlaku($no_voucher, $today);
					// // echo json_encode($no_voucher);
					// if ($cek_berlaku) {
					// 	foreach ($cek_berlaku as $voc) {
					// 		$result['nominal'] = $voc['nominal'];
					// 		$result['sumber'] = $voc['Sumber'];
					// 		$result['jenis_nominal'] = $voc['jenis_nominal'];
					// 		$result['no_voucher'] = $voc['no_voucher'];
					// 	}
					// 	$result['status'] = 1;
					// 	$result['Msg'] = 'Voucher Sukses digunakan';
					// } else {
					// 	$result['status'] = 0;
					// }
				} else {
					$result['status'] = 0;
					$result['Msg'] = 'Maaf Voucher Tidak Aktif';
				}
			}
		} else {
			$result['status'] = 0;
			$result['Msg'] = 'Maaf Voucher Tidak ditemukan';
		}

		echo json_encode($result);
	}

	public function saveVoucher()
	{

		$data   = [
			'no_voucher'  	 => $this->input->post('nomor_voucher'),
			'sumber_voucher' => $this->input->post('sumber'),
			'nominal_voucher'   => $this->input->post('nominal'),
			'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Update'    => date('Y-m-d H:i:s')
		];

		$where = ['No_Transaksi' => $this->input->post('transaksiNo')];

		$query = $this->m_pos->editData($where, $data);

		if ($query == true) {
			$result['Msg']       = 'Voucher Berhasil digunakan';
			$result['Status']    = true;
		} else {
			$result['Msg']       = 'Fatal error.';
			$result['Status']    = false;
		}
		echo json_encode($result);
	}

	// public function cekPromoHET()
	// {

	// 	$total = $this->input->post('Total_Bersih');
	// 	// $total = 40000;
	// 	$cek_promoHET = $this->m_pos->getPromoHET($total);
	// 	// echo json_encode($cek_promoHET);
	// 	if ($cek_promoHET) {
	// 		foreach ($cek_promoHET as $het) {
	// 			$result['discount'] = $het['discount'];
	// 			$result['keterangan'] = $het['keterangan'];
	// 		}
	// 		$result['Status']       = true;
	// 		$result['Msg']       = 'Sukses';
	// 	} else {
	// 		$result['Status']       = false;
	// 		$result['Msg']       = 'Fatal error.';
	// 	}
	// 	echo json_encode($result);
	// }

	public function cekPromoHET()
	{

		$total = $this->input->post('Total_Bersih');
		$no_transaksi = $this->input->post('No_Transaksi');
		$check_item_no_disc_store = $this->m_data_transaksi->cekItemNoGetDiscStore($no_transaksi);
		// $total = 40000;
		// echo json_encode($check_item_no_disc_store);
		if (!$check_item_no_disc_store) {
			$cek_promoHET = $this->m_pos->getPromoHET($total);
			// echo json_encode($cek_promoHET);
			if ($cek_promoHET) {
				foreach ($cek_promoHET as $het) {
					$result['discount'] = $het['discount'];
					$result['id'] = $het['id'];
					$result['keterangan'] = $het['keterangan'];
					$result['test'] = $check_item_no_disc_store;
				}
				$result['Status']       = true;
				$result['Msg']       = 'Sukses';
			} else {
				$result['Status']       = false;
				$result['Msg']       = 'Fatal error.';
			}
		} else {
			$result['discount'] = 0;
			// $result['id'] = 0;
			$result['keterangan'] = '';
			$result['Status']       = true;
			$result['Msg']       = 'Sukses';
		}
		echo json_encode($result);
	}

	public function BatalVoucher()
	{

		$data   = [
			'no_voucher'  	 => '',
			'sumber_voucher' => '',
			'nominal_voucher'   => '',
			'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
			'Tgl_Update'    => date('Y-m-d H:i:s')
		];

		$where = ['No_Transaksi' => $this->input->post('transaksiNo')];

		$query = $this->m_pos->editData($where, $data);

		if ($query == true) {
			$result['Msg']       = 'Voucher Berhasil dibatalkan';
			$result['Status']    = true;
		} else {
			$result['Msg']       = 'Fatal error.';
			$result['Status']    = false;
		}
		echo json_encode($result);
	}

	public function saveDataCust()
	{
		$this->form_validation->set_rules('Nama', 'Nama', 'required');
		$this->form_validation->set_rules('No_Telp', 'No_Telp', 'required');
		$this->form_validation->set_rules('Alamat', 'Alamat', 'required');
		$this->form_validation->set_rules('Jk', 'Jk', 'required');
		$this->form_validation->set_rules('Tgl_Bergabung', 'Tgl_Bergabung', 'required');
		$this->form_validation->set_rules('Status', 'Status', 'required');
		$this->form_validation->set_rules('Id_Tipe', 'Id_Tipe', 'required');

		if ($this->form_validation->run() == false) {
			$result['Msg']       = 'Lengkapi Data';
			$result['Status']    = false;
		} else {
			$plafon = str_replace('.', '', $this->input->post('Nilai_Plafond'));

			$data   = [
				'Nama'          => htmlspecialchars($this->input->post('Nama')),
				'No_Telp'       => htmlspecialchars($this->input->post('No_Telp')),
				'Pekerjaan'     => htmlspecialchars($this->input->post('Pekerjaan')),
				'Alamat'        => htmlspecialchars($this->input->post('Alamat')),
				'Jk'            => htmlspecialchars($this->input->post('Jk')),
				'Tgl_Bergabung' => htmlspecialchars($this->input->post('Tgl_Bergabung')) . ' ' . date('H:i:s'),
				'Status'        => htmlspecialchars($this->input->post('Status')),
				'Kota'          => htmlspecialchars($this->input->post('Kota')),
				'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
				'Id_Tipe'       => htmlspecialchars($this->input->post('Id_Tipe')),
				'Nilai_Plafond' => $plafon,
				'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
				'Tgl_Input'     => date('Y-m-d H:i:s')
			];

			$existing_customer = $this->m_customer->getCustomerByPhone($data['No_Telp']);
			if (count($existing_customer) > 0) {
				$result['Msg']       = 'Nomor Handphone telah digunakan';
				$result['Status']    = false;
			} else {
				$query = $this->m_customer->saveData($data);

				if ($query == true) {

					$result['Msg']       = 'Save Success';
					$result['Status']    = true;

					$result['customer'] = $this->showCustomer();
				} else {
					$result['Msg']       = $this->db->error()['message'];
					$result['Status']    = false;
				}
			}
		}

		echo json_encode($result);
	}

	public function load_cust()
	{
		echo $this->showCustomer();
	}

	public function showCustomer()
	{
		$output = ' <p>Customer</p><select name="Id_Customer" id="Id_Customer" data-role="select" data-validate="required">
		<option value="">Pilih Customer</option>
			<option value="tambah">Tambah Customer</option>';
		$data   = $this->db->get('ta_customer')->result_array();
		foreach ($data as $cust) {
			$output .= '<option value="' . $cust['Id'] . '">' . $cust['Nama'] . ' - ' . $cust['No_Telp'] . '</option>';
		}
		$output .= "</select>";
		return $output;
	}

	public function kirimkey()
	{
		$id_user = $this->session->userdata['logged_in']['Id_User'];
		$user = $this->db->where('Id_User', $id_user)->get('ap_user')->result();
		$dataKey = $this->input->post('var');
		$keysTab = $user[0]->keysTab;
		// $keysTab = '';
		// $keysTab = $user[0]->keysTab;
		// if($keysTab == 1){
		// 	$result['Msg']       = 'Error .. Nomor Invoice Sudah digunakan';
		//     $result['Status']    = false;
		// 	echo json_encode($result);
		// 	die;
		// }
		// $key = 'ada';
		if ($keysTab != null || $keysTab != '') {
			if ($keysTab == $dataKey) {
				echo 'true';
				// echo $dataKey;
			} else {
				echo $dataKey;
			}
		} else {
			echo 'false';
		}
	}

	public function createKey()
	{
		$key = $this->input->post('var');
		$where = ['Id_User' => $this->session->userdata['logged_in']['Id_User']];
		$data   = [
			'keysTab' => htmlspecialchars($this->input->post('var'))
		];
		$query = $this->m_user->editData($where, $data);
		if ($query) {
			echo "key berhasil disimpan ini keynya :" . $key;
		} else {
			echo "gagal simpan keys";
		}
	}

	public function saveRincItemBonus()
	{
		$no_transaksi = $this->input->post('no_transaksi');
		$item_code = $this->input->post('item_code');
		$warehouse = $this->input->post('warehouse');
		$qty = $this->input->post('qty');
		$item_code_source = $this->input->post('item_code_source');
		$setting = $this->db->get_where('ta_setting', ['Id' => 6])->row_array();
		$default_Harga = 'Harga_' . $setting['Nilai'];
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		// $getFranchise = $this->m_pos->getFranchise($id_gerai);

		$cek_stock = $this->cekStok($item_code, $warehouse);

		if ($cek_stock === false) {
			$result['message'] = 'Stock tidak cukup';
			$result['success'] = false;
			echo json_encode($result);
			die;
		} else {
			$produk = $this->m_tbl_produk->getProdukByItemCode($item_code);
			$harga = $produk->$default_Harga;
			$total = $harga * $qty;

			$condition = ['No_Transaksi' => $no_transaksi, 'Discount2' => 100, 'Kd_Produk' => $produk->Kd_Produk];
			$item = $this->m_pos->getItem($condition, $item_code_source);
			if ($item) {
				$data = [
					'qty'			=> $qty,
					'Harga'			=> $harga,
					'Jumlah'		=> $total - ($total * $item->Discount2/100)
				];
				$update = $this->m_pos->editDetail($condition, $data);
				if ($update) {
					$result['message'] = 'Berhasil';
					$result['success'] = true;
				}
			} else {
				$item = $this->m_pos->getItem([
					'No_Transaksi'		=> $no_transaksi,
					'Discount2'			=> 100
				], $item_code_source);
				if ($item) {
					$this->db->delete('ta_rinc_transaksi', ['Id' => $item->Id]);
				}
				$data = [
					'No_Transaksi'		=> $no_transaksi,
					"Kd_Produk"			=> $item_code,
					'Qty'				=> $qty,
					'Kategori'			=> 1,
					'id_warehouse'    => $warehouse,
					'Satuan'        => $produk->Satuan,
					'Harga_Beli'    => $produk->Harga,
					'Harga'         => $harga,
					// 'Discount'     => $disc,
					// Modified Promo Feature 1.0
					'Discount2'     => 100,
					//
					'Jumlah'        => $total - ($total * 100/100),
					'Min_Belanja'   => 0,
					'Diskon_Pk'     => 0,
					'Ppn'           => 0,
					'Tax_Service'   => 0,
					'Catatan'       => 'Bonus Item Pembelian ' . $item_code_source,
					'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
					'Tgl_Input'     => date('Y-m-d H:i:s')
				];

				$doSave = $this->m_pos->saveDetail($data);
				if ($doSave) {
					$result['message'] = 'Berhasil';
					$result['success']	= true;
				} else {
					$result['message'] = 'Gagal';
					$result['success'] = false;
				}
			}
		}
		echo json_encode($result);
	}
}
