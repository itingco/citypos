<?php
defined('BASEPATH') or exit('No direct script access allowed');

class VoidTransaksi extends CI_Controller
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
		$result = [
			'Status' => 200,
			'Msg' => 'Fail',
			'Result' => false,
			'Data' => null
		];

		return $result;
	}

	public function detail(){
		$postedContent = json_decode(file_get_contents("php://input"));
		$noTransaksi = $postedContent->No_Transaksi;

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
}
