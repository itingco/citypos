<?php
defined('BASEPATH') or exit('No direct script access allowed');

class RincTransaksiPos_model extends CI_Model{

    //table detail    
    /**
     * table
     *
     * @var string
     */
    public $table = 'ta_rinc_transaksi';
    public $columnOrder = [
        null,
        'No_Transaksi',
        'Kd_Produk',
        'Qty',
        'Tgl_Input'
    ];
    public $columnSearch = [
        'No_Transaksi',
        'Kd_Produk',
    ];
    public $order = [
        'No_Transaksi',
        'Tgl_Transaksi',
        'Tgl_Input'
    ];


    public function updateRincianTransaksi($kodeProduk, $dataRinc){
        $this->db
            ->where('Kd_Produk', $kodeProduk)
            ->where('Kd_Produk', $kodeProduk)
            ->update($this->table, $dataRinc);

    }

	public function updateRincianTransaksiById($idRinc, $dataRinc){
		$this->db
			->where('Id', $idRinc)
			->update($this->table, $dataRinc);

	}

}
