<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TransaksiPos_model extends CI_Model{

    //table detail    
    /**
     * table
     *
     * @var string
     */
    protected $table = 'ta_transaksi';
    protected $columnOrder = [
        null,
        'No_Transaksi',
        'Tgl_Transaksi'
    ];
    protected $columnSearch = [
        'Id_Toko',
        'Id_Customer',
        'No_Transaksi'
    ];
    protected $order = [
        'No_Transaksi',
        'Tgl_Transaksi',
        'Tgl_Input'
    ];

        
    /**
     * getDataByToko
     *
     * @param  mixed $toko
     * @return void
     */
    public function getDataByToko($toko)
    {
        $this->db
            ->select([
                'tt.No_Transaksi as no_transaksi',
                'tt.Id_Toko',
                'tt.Id_Customer',
                'tt.Tgl_Transaksi as tgl_transaksi',
                'tt.Status as status', 
//                'tt.Nominal_Bayar as total',
                'rt.Nama_Toko as nama_toko',
                'tc.Nama as nama_customer',
				'SUM(trt.Jumlah) AS total',
            ])
            ->from('ta_transaksi tt')
            ->join('ref_toko rt', 'tt.Id_Toko = rt.Id_Toko', 'LEFT')
            ->join('ta_customer tc', 'tt.Id_Customer = tc.Id', 'LEFT')
            ->join('ta_rinc_transaksi trt', 'tt.No_Transaksi = trt.No_Transaksi', 'LEFT')
            ->order_by('tgl_transaksi', 'DESC');

        if($toko !== 'all'){
            $this->db->where('tt.Id_Toko', $toko);
        }
        $this->db->where('tt.status', 1);

        $this->db->group_by([
			'tt.No_Transaksi',
			'tt.Id_Toko',
			'tt.Id_Customer',
			'tt.Tgl_Transaksi',
			'tt.Status',
//			'tt.Nominal_Bayar',
			'rt.Nama_Toko',
			'tc.Nama',
		]);

        $data = $this->db->get()->result_array();
        return $data;
    }
    
    /**
     * detailByNoTransaksi
     *
     * @param  mixed $noTransaksi
     * @return void
     */
    public function detailByNoTransaksi($noTransaksi)
    {
        $this->db
            ->select([
                'trt.Kd_Produk as kode_produk',
                'tp.Nama as nama_produk',
                'trt.Qty as qty',
                'trt.Satuan as satuan',
                'trt.Discount as discount',
                'trt.Harga as harga',
                'trt.Jumlah as jumlah',
				'trt.Id as id_rinc'
            ])
            ->from('ta_rinc_transaksi trt')
            ->join('ta_produk tp', 'trt.Kd_Produk = tp.Kd_Produk', 'LEFT')
            ->where('trt.No_Transaksi', $noTransaksi);
        
        $data = $this->db->get()->result_array();
        return $data;
    }
    
    /**
     * detailTotal
     *
     * @param  mixed $noTransaksi
     * @return void
     */
    public function detailTotal($noTransaksi)
    {
        $this->db
            ->select([
                'SUM(Qty) AS jumlah_item',
                'SUM(Jumlah) AS total_bersih',
                'SUM((Harga)*Qty) AS total_kotor',
                '(SUM((Harga)*Qty) - SUM(Jumlah)) as hemat_anda'
            ])
            ->from('ta_rinc_transaksi trt')
            ->where('trt.No_Transaksi', $noTransaksi);
        $data = $this->db->get()->result_array();
        return $data;
    }

    public function updateTransaksi($noTransaksi, $dataTransaksi){
        

        $this->db
            ->where('No_Transaksi', $noTransaksi)
            ->update($this->table, $dataTransaksi);
    }


}
