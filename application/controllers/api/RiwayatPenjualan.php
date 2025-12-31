<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RiwayatPenjualan extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();

//		load model

	}

	/**
	 * @param $data
	 * @return array
	 */
	private function responseSukses($data){
//		$result['Status']   = 200;
//		$result['Msg']      = "Success";
//		$result['Data']     = $data;
		$result = [
			'Status' => 200,
			'Msg' => 'Success',
			'Result' => true,
			'Data' => $data
		];
		return $result;
	}

	/**
	 * @param $data
	 * @return array
	 */
	private function responseGagal($data){
//		$result['Status']   = 200;
//		$result['Msg']      = "Success";
//		$result['Data']     = null;
		$result = [
			'Status' => 200,
			'Msg' => 'Fail',
			'Result' => false,
			'Data' => null
		];

		return $result;
	}

	public function index(){
//		tampilkan data berdasarkan tanggal hari ini
		$postedContent = json_decode(file_get_contents("php://input"));

		$idUser = $postedContent->Id_User;
		$idToko = $postedContent->Id_Toko;
		$tgl = isset($postedContent->tgl) ? $postedContent->tgl : date('Ymd');

		$riwayat = $this->db->select([
				'tt.No_Transaksi',
				'tt.id_gerai',
				'tt.Tgl_Transaksi',
				'SUM(trt.Qty) as total_qty',
				'SUM(trt.Jumlah) as total',
				'tc.Nama as customer',
			 	'tt.Nominal_Bayar',
				'tt.Nominal_Bayar - SUM(trt.Jumlah) as nominal_kembalian'
			])->from('ta_transaksi tt')
			->join('ta_rinc_transaksi trt', 'tt.No_Transaksi = trt.No_Transaksi', 'LEFT')
			->join('ta_customer tc', 'tt.Id_Customer = tc.Id', 'LEFT')
			->where([
				'tt.id_gerai' => $idToko,
				'tt.Tgl_Transaksi' => $tgl,
				'tt.status' => 1
			])->group_by([
				'tt.No_Transaksi' ,
				'tt.id_gerai' ,
				'tt.Tgl_Transaksi',
				'tc.Nama',
				'tt.Nominal_Bayar'
			])->get()
			->result_array();
		if($riwayat){
			$result = $this->responseSukses($riwayat);
		}else{
			$result = $this->responseGagal($riwayat);
		}

		echo json_encode($result);
	}

//	tes aja
	public function detail(){
		$postedContent = json_decode(file_get_contents("php://input"));
		$noTransaksi = $postedContent->No_Transaksi;
		// $noTransaksi ='INC/SI/G-KSR/211228/022';

		$detail = $this->db->select([
							'trt.Kategori',
							'trt.Kd_Produk',
							'trt.Qty',
							'trt.Satuan',
							'trt.Harga',
							'trt.Discount',
							'tp.Nama',
							'rkp.Keterangan as nama_kategori',
							'CEILING (trt.Harga - (trt.Harga * (trt.Discount/100.))) as sub_total'
							])->from('ta_rinc_transaksi trt')
							->join('ta_produk tp', 'trt.Kd_Produk = tp.Kd_Produk', 'LEFT')
							->join('ref_kategori_produk rkp', 'trt.Kategori = rkp.Id', 'LEFT')
							->where('trt.No_Transaksi', $noTransaksi)
							->get()
							->result_array();

		if($detail){
			$result = $this->responseSukses($detail);
		}else{
			$result = $this->responseGagal($detail);
		}

		echo json_encode($result);
	}

	public function cetakStruk()
	{
		set_time_limit(0);
		ini_set('memory_limit', '-1');

		$No_Transaksi = $this->input->get('No_Transaksi');
		$Id_User = $this->input->get('Id_User');
		$Bayar = $this->input->get('Bayar');
		// $No_Transaksi = 'INC/SI/G-KSR/211223/021';
		// $Id_User = '102';
		// $Bayar = '1700000';
		

		$this->load->library('crystalreport', array('file' => 'StrukType_2_76mm'));
		$this->crystalreport->ClearData();
		$this->crystalreport->SetConnectionTable(1);
		$this->crystalreport->SetParameterField(1, (string) $No_Transaksi);
		$this->crystalreport->SetParameterField(2, (string) $Id_User);
		$this->crystalreport->SetParameterField(3, (int) $Bayar);
		$this->crystalreport->CollectReport($Id_User);

		$this->crystalreport->generateReport('Struk', '31', $Id_User); // "Nama File", "Format Report"


		
	}
}
