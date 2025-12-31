<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mobile_C extends CI_Controller
{

    var $tbl_transaksi, $tbl_rinc_transaksi;
    function __construct()
    {
        parent::__construct();
//        $this->load->model('Pos');
//        $this->load->model('Produk');
//        $this->load->model('Customer');
        $this->load->model([
        	'Transaksi/Pos_model' => 'Pos',
			'Api/Customer_model' => 'Customer',
			'Master/Produk_model' => 'Produk'
		]);
		$this->load->model('m_pos');
        $this->tbl_transaksi = 'ta_transaksi';
        $this->tbl_rinc_transaksi = 'ta_transaksi';
    }

	/**
	 * @param $data
	 * @return array
	 */
	private function responseSukses($data){
		return [
			'Status' => 200,
			'Msg'    => 'Success',
			'Data'   => $data
		];
	}

	/**
	 * @param $data
	 * @return array
	 */
	private function responseGagal($data){
		return [
			'Status' => 200,
			'Msg'    => "Fail",
			'Data'   => null
		];
	}

	/**
	 * create no transaksi untuk mobile
	 */
	public function CreateTransaksi()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
		// $Id_User = 102;
        // $Id_Toko = 1;
		// echo $Id_Toko;
		// return false;
        $Tahun          = date('Y');
        $Bulan          = date('m');

        $Ref_Toko = $this->db->get_where('tb_gerai', ['id_gerai' => $Id_Toko])->result_array();
		
			$this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
			$this->db->where('MONTH(Tgl_Transaksi)', $Bulan);
			// $Tahun    = date('Y');
			// $Bulan    = date('m');

			// $all_transaction = $this->db->where('id_gerai', $Id_Toko)->get('ta_transaksi')->num_rows();
			$all_transaction = $this->db->where('Status !=', 0)->where('id_gerai', $Id_Toko)->get('ta_transaksi')->num_rows();
			$transaction = str_pad(($all_transaction + 1), 3, '0', STR_PAD_LEFT);
			// $Kd_Perusahaan = str_pad(($Id_Toko), 2, '0', STR_PAD_LEFT);
			$n = 5;
			$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$hasil = '';
	  
		for ($i = 0; $i < $n; $i++) {
			$index = rand(0, strlen($characters) - 1);
			$hasil .= $characters[$index];
		}
	
		$transaksiKe = date('y') . date('m') . date('d').'/'.$hasil;
			// $transaksiKe = 'CH/' . $Ref_Toko[0]['kd_gerai'] . '/' . date('y') . date('m') . date('d') . '/' . $transaction;

			$dataTransaksi = $this->db->get_where('ta_transaksi', ['No_Transaksi' => $transaksiKe])->row_array();
		// 	echo $transaksiKe;
		// return false;
			// Hapus Temp Transaksi
			if ($dataTransaksi) {
				$this->db->where('No_Transaksi', $transaksiKe);
				$query = $this->db->delete('ta_transaksi');
			}
			$data   = [
				'No_Transaksi'  => $transaksiKe,
				'id_gerai'       => $Id_Toko,
				'Tgl_Transaksi' => DATE('Y-m-d'),
				'Id_Customer'   => null,
				'Kode_Bank'     => null,
				'No_Order'      => null,
				'Status'        => 0,
				'Nominal_Voc'   => 0,
				'Id_Karyawan'   => null,
				'User_Input'    => $Id_User,
				'Tgl_Input'     => date('Y-m-d H:i:s')
			];
			// var_dump($data);

			$query = $this->Pos->saveData($data);
		// }

        if ($query == true) {
			$result = [
				'Msg'           => '',
				'Status'        => true,
				'No_Transaksi'  => $transaksiKe,
				'Tgl_Transaksi' => DATE('Y-m-d')
			];
        } else {
			$result = [
				'Msg'           => $this->db->error()['message'],
				'Status'        => false,
				'No_Transaksi'  => "",
				'Tgl_Transaksi' => ""
			];
        }

        echo json_encode($result);
    }


    // public function CreateTransaksi()
    // {
    //     $postedContent = json_decode(file_get_contents("php://input"));

    //     $Id_User = $postedContent->Id_User;
    //     $Id_Toko = $postedContent->Id_Toko;

    //     $Tahun          = date('Y');
    //     $Bulan          = date('m');

    //     $this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
    //     $this->db->where('MONTH(Tgl_Transaksi)', $Bulan);
    //     $all_transaction = $this->db->where('Id_Toko', $Id_Toko)->get('ta_transaksi')->num_rows();
    //     $transaction = str_pad(($all_transaction + 1), 4, '0', STR_PAD_LEFT);
    //     $Kd_Perusahaan = str_pad(($Id_Toko), 2, '0', STR_PAD_LEFT);

    //     $Transaksi_Ke = $Kd_Perusahaan . '-' . date('y') . date('m') . $transaction;

    //     $dataTransaksi = $this->db->get_where('ta_transaksi', ['No_Transaksi' => $Transaksi_Ke])->row_array();

    //     // Hapus Temp Transaksi
    //     if ($dataTransaksi) {
    //         $this->db->where('No_Transaksi', $Transaksi_Ke);
    //         $query = $this->db->delete('ta_transaksi');
    //     }

    //     $data   = [
    //         'No_Transaksi'  => $Transaksi_Ke,
    //         'Id_Toko'       => $Id_Toko,
    //         'Tgl_Transaksi' => DATE('yy-m-d'),
    //         'Id_Customer'   => null,
    //         'Kode_Bank'     => null,
    //         'No_Order'      => null,
    //         'Status'        => 0,
    //         'Nominal_Voc'   => 0,
    //         'Id_Karyawan'   => null,
    //         'User_Input'    => $Id_User,
    //         'Tgl_Input'     => date('Y-m-d H:i:s')
    //     ];
    //     // var_dump($data);

    //     $query = $this->Pos->saveData($data);

    //     if ($query == true) {
    //         $result['Msg']              = "";
    //         $result['Status']           = true;
    //         $result['No_Transaksi']     = $Transaksi_Ke;
    //         $result['Tgl_Transaksi']    = DATE('yy-m-d');
    //     } else {
    //         $result['Msg']       = $this->db->error()['message'];
    //         $result['Status']    = false;
    //         $result['No_Transaksi']     = "";
    //         $result['Tgl_Transaksi']    = "";
    //     }

    //     echo json_encode($result);
    // }


    public function getDataProduk()
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Nama, B.Keterangan AS Kategori, A.Satuan, A.Url_Img');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori');
        $data = $this->db->get('ta_produk A')->result_array();
        // $data = $this->Produk->getData();
        if ($data) {
            $result['Status']   = 200;
            $result['Msg']      = "Success";
            $result['Data']     = $data;
        } else {
            $result['Status']   = 0;
            $result['Msg']      = "Success";
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function getKeranjang()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $this->db->select('A.Id, A.No_Transaksi, A.Kd_Produk, B.Nama, A.Qty, C.Keterangan AS Kategori, B.Satuan, A.Jumlah AS Harga, A.Discount, A.Catatan, B.Url_Img');
        $this->db->join('ta_produk B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->join('ref_kategori_produk C', 'B.Kd_Kategori = C.Kd_Kategori', 'LEFT');
        $arr = $this->db->get_where('ta_rinc_transaksi A', ['A.No_Transaksi' => $No_Transaksi])->result_array();

        $Data = array();
        foreach ($arr as $key) {
            $array = [
                "Id"           => $key["Id"],
                "No_Transaksi" => $key["No_Transaksi"],
                "Kd_Produk"    => $key["Kd_Produk"],
                "Nama"         => $key["Nama"],
                "Kategori"     => $key["Kategori"],
                "Satuan"       => $key["Satuan"],
                "Qty"          => $key["Qty"],
                "Diskon"       => $key["Discount"],
                "Harga"        => 'Rp. ' . number_format($key["Harga"], 0, ',', '.'),
                "Catatan"      => $key["Catatan"],
                "Url_Img"      => $key["Url_Img"]
            ];

            array_push($Data, $array);
        }

        $result["Status"]   = 200;
        $result['Result']   = true;
        $result['Msg']      = 'Success.';
        $result['Data']     = $Data;

        echo json_encode($result);
    }

    // Cek Stok
    private function cekStok($Kd_Produk, $Qty, $Id_Toko)
    {
        $this->db->where('Kd_Produk', $Kd_Produk);
        $Stok = $this->db->get('Tbl_Stok_Toko('.$Id_Toko.')')->row_array();

        if ($Stok) {
            $Sisa_Stok = $Stok['Sisa_Stok'];
            if ($Sisa_Stok < $Qty) {
                return false;
            } else {
                return $Sisa_Stok;
            }
        } else {
            return false;
        }
    }

    public function saveBarcode()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Barcode = $postedContent->Barcode;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
		$warehouse =  $this->m_pos->getIDwarehouse($Id_Toko);

        $Produk = $this->db->get_where('ta_produk', ["Barcode" => $Barcode])->result();

        if ($Produk) {
            $Kd_Produk = $Produk[0]->Kd_Produk;

            $CekStok = $this->cekStok($Kd_Produk, 1, $Id_Toko);

            if ($CekStok == false) {
                $result["Status"]   = 200;
                $result['Result']   = false;
                $result['Msg']      = 'Stok Tidak Cukup';
                $result['Data']     = [];
                echo json_encode($result);
                die;
            }

            $Setting = $this->db->get_where('ta_Setting', ['Id' => 6])->row_array();
            $default_Harga = 'Harga_' . $Setting['Nilai'];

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
            $Diskon = floor(($Harga * $Produk[0]->Diskon) / 100);
            $Total = $Harga - $Diskon;

            $data_rinc   = [
                'No_Transaksi'  => $No_Transaksi,
                'Kd_Produk'     => $Kd_Produk,
                'Qty'           => 1,
                'Kategori'      => 1, //Produk
                'Satuan'        => $Produk[0]->Satuan,
                'Harga_Beli'    => $Produk[0]->Harga_6,
                'Harga'         => $Harga,
                'Discount'      => $Produk[0]->Diskon,
                'Jumlah'        => $Total,
                'Min_Belanja'   => $Min_Bel,
                'Diskon_Pk'     => $Pro_K,
                'Ppn'           => 0,
				'id_warehouse'	=> $warehouse,
				'type'			=> $Produk[0]->Tipe,
                'Tax_Service'   => 0,
                'Catatan'       => '',
                'User_Input'    => $Id_User,
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];


            $CekBelanja = $this->db->where(['Kd_Produk' => $Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

            if ($CekBelanja) {
                $result["Status"]   = 200;
                $result["Result"]   = true;
                $result['Msg']      = 'Kode Produk Sudah Terinput.';
                $result["Data"]     = [];
            } else {
                $query = $this->Pos->saveDetail($data_rinc);

                if ($query == true) {
                    $result["Status"]   = 200;
                    $result["Result"]   = true;
                    $result['Msg']      = 'Simpan Data Berhasil';
                    $result["Data"]     = [];
                } else {
                    $result["Status"]   = 200;
                    $result["Result"]   = false;
                    $result['Msg']      = $this->db->error();
                    $result["Data"]     = [];
                }
            }
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "Produk Tidak Ditemukan.";
            $result["Data"]     = [];
        }

        echo json_encode($result);
    }

	public function detailProduct()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

       
        $Barcode = $postedContent->Barcode;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
		// $Barcode = '6928073603246';
		// $Id_User = '102';
		// $Id_Toko = 1;

        // $Produk = $this->db->get_where('ta_produk', ["Barcode" => $Barcode])->result_array();
		$this->db->select('A.Id, A.Kd_Produk, A.Nama, B.Keterangan AS Kategori, A.Satuan, A.Url_Img, A.Spesification, A.Harga_6, A.Diskon');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori');
        $Produk = $this->db->get_where('ta_produk A',  ["Barcode" => $Barcode])->result_array();

        if ($Produk) {
            $Kd_Produk = $Produk[0]['Kd_Produk'];

            $CekStok = $this->cekStok($Kd_Produk, 1, $Id_Toko);

            if ($CekStok == false) {
                $result["Status"]   = 201;
                $result['Result']   = false;
                $result['Msg']      = 'Stok Tidak Ada';
                $result['Data']     = [];
                echo json_encode($result);
                die;
            }

			
			$result["Nama_Produk"] 	= $Produk[0]["Nama"];
				$result["Kd_Produk"]    = $Produk[0]["Kd_Produk"];
				$result["Harga"]     	= 'Rp. ' . number_format($Produk[0]["Harga_6"], 0, ',', '.');
				$result["Satuan"]		= $Produk[0]["Satuan"];
				$result["Spesification"]	= $Produk[0]["Spesification"];
				$result["Diskon" ]		= $Produk[0]["Diskon"];
				$result["Url_Img"]		= $Produk[0]["Url_Img"];
				$result["Kategori"]		= $Produk[0]["Kategori"];
			

            $result["Status"]   = 200;
            $result["Result"]   = true;
            $result["Msg"]      = "Produk Tersedia";
            $result["Data"]     = [];

        }else{

			$result["Status"]   = 201;
            $result["Result"]   = false;
            $result["Msg"]      = "Produk tidak ditemukan";
            $result["Data"]     = [];
		}

        echo json_encode($result);
    }


    public function deleteData()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id = $postedContent->Id;
        $Kd_Produk = $postedContent->Kd_Produk;

        $query  = $this->Pos->deleteRinc($Kd_Produk, $Id);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Data Berhasil Di Hapus . . .';
            $result['Result']   = true;
            $result['Data']     = [];
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function getCustomer()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;

        $this->db->select('Id, Nama AS Nama_Customer, Alamat AS Alamat_Customer, No_Telp AS No_Hp');
        $this->db->from('ta_customer');
        $data = $this->db->get()->result_array();

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }

    public function searchCustomer()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;
        $Key = $postedContent->Key;

        $this->db->select('Id, Nama AS Nama_Customer, Alamat AS Alamat_Customer, No_Telp AS No_Hp');
        $this->db->from('ta_customer');
        $this->db->like('Nama', $Key);
        $data = $this->db->get()->result_array();

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }


    public function getTipeCustomer()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;

        $this->db->select('Id, Nama, Keterangan, Diskon');
        $this->db->from('ref_tipe');
        $data = $this->db->get()->result_array();

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }

    public function getBank()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;

        $this->db->select('Id, Kode_Bank, Nama');
        $this->db->from('ref_bank');
        $data = $this->db->get()->result_array();

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }

    public function saveCustomer()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Nama_Customer = $postedContent->Nama_Customer;
        $Alamat = $postedContent->Alamat;
        $No_Hp = $postedContent->No_Hp;
        $Tipe_Customer = $postedContent->Tipe_Customer;
        $Jenis_Kelamin = $postedContent->Jenis_Kelamin;
        $Kota = $postedContent->Kota;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $plafon = 0;

        $data   = [
            'Nama'          => $Nama_Customer,
            'No_Telp'       => $No_Hp,
            'Pekerjaan'     => "",
            'Alamat'        => $Alamat,
            'Jk'            => $Jenis_Kelamin,
            'Tgl_Bergabung' => date('Y-m-d H:i:s'),
            'Status'        => 1,
            'Kota'          => $Kota,
            'Keterangan'    => "",
            'Id_Tipe'       => $Tipe_Customer,
            'Nilai_Plafond' => $plafon,
            'User_Input'    => $Id_User,
            'Tgl_Input'     => date('Y-m-d H:i:s')
        ];

        $query = $this->Customer->saveData($data);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = [];
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }


    public function upPosCustomer()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Id_Customer = $postedContent->Id_Customer;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $data   = [
            'Id_Customer'   => $Id_Customer
        ];

        $where   = [
            'No_Transaksi'   => $No_Transaksi
        ];

        $query = $this->Pos->editData($where, $data);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = [];
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function getTransaksi()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Id_User = $postedContent->Id_User;

        $sp = "[dbo].[Sp_Transaksi] ?";
        $params = array(
            'No_Transaksi' => $No_Transaksi
        );
		$voc ='';
        $arr = $this->db->query($sp, $params)->result_array();
		$diskonHET = ($arr[0]["discount"]/100)*$arr[0]["jmlBersih"];
		$totalDiskon = $arr[0]["jmlDiskon"] + $diskonHET + $arr[0]["nominal_voucher"];
		$hasil='';
		
		if($arr[0]["jmlKotor"] >= 500000){
			$voc = 0;
		}else{
			$voc = 0;
		}

		if($arr[0]["nominal_voucher"] != 0){
			$totalDiskon = $arr[0]["jmlDiskon"] + $arr[0]["nominal_voucher"];
			$diskonpromo = 0;
			$hasil = 1;
		}else{
			$totalDiskon = $arr[0]["jmlDiskon"] + $diskonHET;
			$diskonpromo = $arr[0]["discount"];
			
			$hasil = 0;
		}
		$jmlhBersih = $arr[0]["jmlKotor"]-$totalDiskon;
        $Data = array([
            "Nama_Customer" => $arr[0]["Nama_Customer"],
            "jmlItem"       => $arr[0]["jmlItem"],
            "jmlKotor"      => 'Rp. ' . number_format($arr[0]["jmlKotor"], 0, ',', '.'),
            "jmlDiskon"     => 'Rp. ' . number_format($totalDiskon, 0, ',', '.'),
            "jmlBersih"     => 'Rp. ' . number_format($jmlhBersih, 0, ',', '.'),
			"DiskonHET"		=> $diskonpromo,
			"Voc"			=> $voc,
			"nominalVoucher"=> $arr[0]["nominal_voucher"],
			"Hasil"			=> $hasil
        ]);

        if ($arr) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = $Data;
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function updateRincKeranjang()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id = $postedContent->Id;
        $No_Transaksi = $postedContent->No_Transaksi;
        $Qty = $postedContent->Qty;
        $Catatan = $postedContent->Catatan;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
		$DiskonItem = $postedContent->Diskon;

		// $No_Transaksi = 'INC/SI/G-AMP/211215/008';
		// $Id = '75';
        // $Qty = '1';
        // $Catatan ="";
        // $Id_User = 1;
        // $Id_Toko = 0;
		// $DiskonItem = 2;

		

        $arr = $this->db->get_where('ta_rinc_transaksi', ["Id" => $Id, "No_Transaksi" => $No_Transaksi])->result_array();
        $Kd_Produk = $arr[0]['Kd_Produk'];

        $CekStok = $this->cekStok($Kd_Produk, $Qty, $Id_Toko);
        if ($CekStok == false) {
            $result["Status"]   = 200;
            $result['Result']   = false;
            $result['Msg']      = 'Stok Tidak Cukup';
            $result['Data']     = [];
            echo json_encode($result);
            die;
        }

        $Harga = $arr[0]["Harga"] * (int) $Qty;
        // $Diskon = floor(($Harga * $arr[0]["Discount"]) / 100);
		$Diskon = floor(($Harga * $DiskonItem) / 100);
        $Total = $Harga - $Diskon;

        $data   = [
            'Qty'           => $Qty,
            'Jumlah'        => $Total,
            'Catatan'       => $Catatan,
			'Discount'      => $DiskonItem
        ];

        $where   = [
            'Id'   => $Id,
            'No_Transaksi' => $No_Transaksi
        ];

        $query = $this->Pos->editDetail($where, $data);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = [];
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

	public function saveVoucher(){
		$postedContent = json_decode(file_get_contents("php://input"));
        $Nomor_Voucher = $postedContent->Nomor_Voucher;
		$No_Transaksi = $postedContent->No_Transaksi;
        // $Id_User = $postedContent->Id_User;
        // $Id_Toko = $postedContent->Id_Toko;
		// $Nomor_Voucher ='VC1811217351';
		// $No_Transaksi = 'INC/SI/G-KSR/211222/018';

		$cekno_voucher = $this->db->get_where('ta_voucher', ['no_voucher' => $Nomor_Voucher])->row_array();
		$today = date('Y-m-d');
		// echo $today;
		// return false;
		if($cekno_voucher){
			$cek_tersedia= $this->db->get_where('ta_transaksi', ['no_voucher' => $Nomor_Voucher])->row_array();
				if($cek_tersedia){
					$result['Status'] = 200;
					$result['Msg'] = 'Maaf Voucher Sudah pernah digunakan';
					$result['Result'] = false;
				}else{
					// echo $cekno_voucher['Status'];
					// return false;
					if($cekno_voucher['Status'] == 1){
						$arr = $this->m_pos->cekBerlaku($Nomor_Voucher, $today);
						// echo json_encode($cek_berlaku);
						// return false;
						if($arr){
							
							$input =[
								'no_voucher'        => $Nomor_Voucher,
								'sumber_voucher'    => $arr[0]['Sumber'],
								'nominal_voucher'	=> $arr[0]['nominal']
							];
							$Data = array([
								'Nominal_Voucher' => $arr[0]['nominal'],
								'Sumber_Voucher'  => $arr[0]['Sumber']
							]);
							$result['Data'] = $Data;
							$result['Result'] = true;
							$result['Status'] = 200;
							$result['Msg'] = 'Voucher Sukses digunakan';
							$where   = [
								'No_Transaksi'  => $No_Transaksi
							];

							$query = $this->Pos->editData($where, $input);
						}else{
							$result['Status'] = 200;
							$result['Result'] = false;
							$result['Msg'] = 'Masa Berlaku Voucher tidak Valid';
						}
					}else{
						$result['Status'] = 200;
						$result['Result'] = false;
						$result['Msg'] = 'Maaf Voucher Tidak Aktif';
					}
				}		
		}else{
			$result['Status'] = 201;
			$result['Result'] = false;
			$result['Msg'] = 'Maaf Voucher Tidak ditemukan';
		}

		echo json_encode($result);
	}

	public function cancelVoucher(){
		$postedContent = json_decode(file_get_contents("php://input"));
        $No_Transaksi = $postedContent->No_Transaksi;

		$data=[
			'no_voucher' 		=> 0,
			'sumber_voucher'	=> '',
			'nominal_voucher'	=> 0
		];
		$where = [
			'No_Transaksi'  => $No_Transaksi
		];

		$query = $this->Pos->editData($where, $data);
		if($query){
			$result['Status'] = 200;
			$result['Msg'] = 'Batal menggunakan Voucher';
		}else{
			$result['Status'] = 201;
			$result['Msg'] = 'Gagal Membatalkan Voucher';
		}


		echo json_encode($result);
	}

    public function saveTransaksi()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $No_Transaksi = $postedContent->No_Transaksi;
		$Catatan = '-';
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
		$DiskonHET = $postedContent->DiskonHET;
		// $No_Transaksi ='INC/SI/G-KSR/211222/010';
		// $Catatan = '';
        // $Id_User = '102';
        // $Id_Toko = 1;
		// $DiskonHET = 3;
		$Tahun    = date('Y');
        $Bulan    = date('m');
		$getCodeGerai = $this->m_pos->getGerai($Id_User);
		$this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
        $this->db->where('MONTH(Tgl_Transaksi)', $Bulan);
		$all_transaction = $this->db->where('Status !=', 0)->where('id_gerai', $Id_Toko)->get('ta_transaksi')->num_rows();
		$transaction = str_pad(($all_transaction + 1), 3, '0', STR_PAD_LEFT);
		$Transaksi_Ke = 'CH/'.$getCodeGerai. '/'. date('y') . date('m') . date('d') . '/' . $transaction;


		// $No_Transaksi = $this->input->post('No_Transaksi');
		$transaksi = $this->db->where('No_Transaksi', $No_Transaksi)->get('ta_transaksi')->result();
		$id = $transaksi[0]->id;

        $data   = [
			'No_transaksi'	=> $Transaksi_Ke,
            'Status'        => 1,
            'Keterangan'    => $Catatan,
			'diskon_het'	=> $DiskonHET
        ];
		$data2 = [
			'No_transaksi' => $Transaksi_Ke
		];

		$where2 = ['No_transaksi' => $No_Transaksi];
		$where = ['id' => $id];

        $cekListKeranjang = $this->db->get_where('ta_rinc_transaksi', ['No_Transaksi' => $No_Transaksi])->result_array();

        $cekCustomer = $this->db->get_where('ta_transaksi', ['No_Transaksi' => $No_Transaksi])->result_array();

        if ($cekCustomer[0]['Id_Customer'] == "" || $cekCustomer[0]['Id_Customer'] == 'NULL') {
            $result['Status']   = 200;
            $result['Msg']      = 'Customer Belum Ada.';
            $result['Result']   = false;
            $result['Data']     = [];

            echo json_encode($result);
            die;
        }

        if (empty($cekListKeranjang)) {
            $result['Status']   = 200;
            $result['Msg']      = 'List Keranjang Kosong';
            $result['Result']   = false;
            $result['Data']     = [];

            echo json_encode($result);
            die;
        }

        $query = $this->Pos->editData($where, $data);
		$query2 = $this->m_pos->editDetail($where2, $data2);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = [];
			$result['No_Transaksi'] = $Transaksi_Ke;
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function getPembayaran()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;


        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, C.Nama AS Nama_Customer, SUM(B.Harga * B.Qty) AS Total, SUM(B.Jumlah) AS Total_Bayar, SUM(B.Qty) AS Jumlah_Item, A.nominal_voucher, A.diskon_het');
        $this->db->join('ta_rinc_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
        $this->db->join('ta_customer C', 'A.Id_Customer = C.Id', 'LEFT');
        $this->db->where('A.No_Transaksi', $No_Transaksi);
        $this->db->group_by('A.No_Transaksi, A.Tgl_Transaksi, C.Nama, A.diskon_het, A.nominal_voucher');
        $arr = $this->db->get('ta_transaksi A')->result_array();
		$diskon_het = ($arr[0]["diskon_het"]/100)*$arr[0]["Total_Bayar"];
        $Diskon = $arr[0]["Total"] - $arr[0]["Total_Bayar"] + ($arr[0]['nominal_voucher'] + $diskon_het );
		$GrandTotal = $arr[0]["Total"]- $Diskon;

        $Data = array([
            "No_Transaksi"  => $arr[0]["No_Transaksi"],
            "Tgl_Transaksi" => $arr[0]["Tgl_Transaksi"],
            "Nama_Customer" => $arr[0]["Nama_Customer"],
            "Total"         => 'Rp. ' . number_format($arr[0]["Total"], 0, ',', '.'),
            "Total_Bayar"   => 'Rp. ' . number_format($GrandTotal, 0, ',', '.'),
            "Diskon"        => 'Rp. ' . number_format($Diskon, 0, ',', '.'),
            "Jumlah_Item"   => $arr[0]["Jumlah_Item"]
        ]);

        if ($arr) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = $Data;
        } else {
            $result['Status']   = 200;
            $result['Msg']      = 'Data Tidak Ditemukan.';
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function savePembayaran()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
        $No_Transaksi = $postedContent->No_Transaksi;
        $Bayar = $postedContent->Bayar;
        $Pembayaran = $postedContent->Pembayaran;
        $No_Ref = $postedContent->No_Ref;
        $Ket_Voc = $postedContent->Ket_Voc;
        $Voc = $postedContent->Voc == "" || $postedContent->Voc == null ? 0 : $postedContent->Voc;

        // $Bayar = str_replace('.', '', $this->input->post('Bayar'));
        // $Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));

        $arrCaraPembayaran = $this->db->get_where('ref_pembayaran', ['Nama_Pembayaran' => $Pembayaran])->result_array();



        if (empty($arrCaraPembayaran)) {
            $result['Status']   = 200;
            $result['Msg']      = 'Data Cara Pembayaran Tidak Ditemukan.';
            $result['Result']   = false;
            $result['Data']     = [];
            echo json_encode($result);
            die;
        }

        $Kd_Pembayaran = $arrCaraPembayaran[0]["Kd_Pembayaran"];

        $Kd_Bank = $Kd_Pembayaran == 2 ? $postedContent->Kd_Bank : "";

        $data = [
            'Kd_Pembayaran' => $Kd_Pembayaran,
            'Nominal_Bayar' => $Bayar,
            'Nominal_Voc'   => $Voc,
            'Ket_Voc'       => $Ket_Voc,
            'Tgl_JthTempo'  => null,
            'Kode_Bank'     => $Kd_Bank,
            'No_Ref'        => $No_Ref
        ];
        $where = ['No_Transaksi' => $No_Transaksi];
        $query = $this->Pos->editData($where, $data);

        $result['Status']   = 200;
        $result['Msg']      = 'Success';
        $result['Result']   = true;
        $result['Data']     = [];
        echo json_encode($result);
    }

    public function Struk1()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $No_Transaksi = $this->input->get('No_Transaksi');
        $Id_User = $this->input->get('Id_User');
        $Bayar = $this->input->get('Bayar');

		// $No_Transaksi = 'INC/SI/G-KSR/211223/021';
        // $Id_User = '102';
        // $Bayar = '1700000';


        $this->load->library('crystalreport', array('file'=> 'StrukType_2_76mm'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $No_Transaksi);
        $this->crystalreport->SetParameterField(2, (string) $Id_User);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport($Id_User);

        $this->crystalreport->generateReport('Struk.pdf', '31', $Id_User); // "Nama File", "Format Report"
    }

    public function getNoPenerimaan()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
        $datepass = strtotime("-7 day");
        $Tgl = date('Y-m-d');
        $TglLalu = date('Y-m-d', $datepass);

        $Tgl_Start = ($postedContent->TglStart) == "" ? $TglLalu : $postedContent->TglStart;
        $Tgl_End = ($postedContent->TglEnd) == "" ? $Tgl : $postedContent->TglEnd;

        $this->db->select('Id, No_Terima AS No_Penerimaan, Tgl_Terima');
        $this->db->order_by('Tgl_Terima', 'DESC');
        $this->db->where([
            'Tgl_Terima >=' => $Tgl_Start,
            'Tgl_Terima <=' => $Tgl_End,
            'id_gerai' => $Id_Toko
        ]);
        $data = $this->db->get('ta_penerimaan')->result_array();

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }

    public function getKategori()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $Id_User = $postedContent->Id_User;

        $this->db->select('Id, Kd_Kategori, Keterangan');
        $this->db->from('ref_kategori_produk');
        $arrData = $this->db->get()->result_array();
        $arr = array([
            'Id' => '',
            'Kd_Kategori' => '',
            'Keterangan' => 'Semua Kategori'
        ]);

        $data = array_merge($arr, $arrData);

        $result['Status']   = 200;
        $result['Msg']      = 'Success.';
        $result['Result']   = true;
        $result['Data']     = $data;

        echo json_encode($result);
    }




    public function getArrTransaksi()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Tgl_Start = ($postedContent->Tgl_Start) == "" ? date('Y-m-d') : $postedContent->Tgl_Start;
        $Tgl_End = ($postedContent->Tgl_End) == "" ? date('Y-m-d') : $postedContent->Tgl_End;
        $Id_Toko = $postedContent->Id_Toko;
        $Id_User = $postedContent->Id_User;

        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, A.Id_Customer, B.Nama');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', "INNER");
        $this->db->where([
            'A.Tgl_Transaksi >=' => $Tgl_Start,
            'A.Tgl_Transaksi <=' => $Tgl_End,
            "A.Status"           => 1,
            'A.id_gerai'          => $Id_Toko
        ]);
        $this->db->order_by('A.Tgl_Transaksi', 'DESC');
        $arr = $this->db->get('ta_transaksi A')->result_array();

        if ($arr) {
            $result['Status']   = 200;
            $result['Msg']      = 'Success.';
            $result['Result']   = true;
            $result['Data']     = $arr;
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function VoidTransaction()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi = $postedContent->No_Transaksi;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $data   = [
            'Status'        => 2
        ];

        $where   = [
            'No_Transaksi'  => $No_Transaksi
        ];

        $query = $this->Base_model->editData($this->tbl_transaksi, $where, $data);

        if ($query == true) {
            $result['Status']   = 200;
            $result['Msg']      = 'Void Transaction Success';
            $result['Result']   = true;
            $result['Data']     = [];
        } else {
            $result['Status']   = 200;
            $result['Msg']      = $this->db->error()['message'];
            $result['Result']   = false;
            $result['Data']     = [];
        }

        echo json_encode($result);
    }

    public function getProduk()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Key_Search = $postedContent->Key_Search;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $this->db->like('Kd_Produk', $Key_Search);
        $this->db->where('Sisa_Stok !=', 0);
        $this->db->or_like('Nama', $Key_Search);
        $this->db->where('Sisa_Stok !=', 0);
        $data = $this->db->get('Tbl_Stok_Toko('.$Id_Toko.')')->result_array();
        $array = array();

        foreach ($data as $a) {
            $arr = [
                'Kd_Produk' => $a["Kd_Produk"],
                'Nama'      => $a["Nama"],
                'Satuan'    => $a["Satuan"],
                'Harga_3'   => 'Rp. ' . number_format($a["Harga_3"], 0, ',', '.'),
                'Harga_2'   => 'Rp. ' . number_format($a["Harga_2"], 0, ',', '.'),
                'Diskon'    => $a["Diskon"],
                'Sisa_Stok' => $a["Sisa_Stok"],
                'Url_Img'   => $a["Url_Img"]
            ];

            array_push($array, $arr);
        }

        $result["Status"]   = 200;
        $result['Result']   = true;
        $result['Msg']      = '';
        $result['Data']     = $array;
        echo json_encode($result);
    }

    public function getAllProduk()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Key_Search = $postedContent->Key_Search;
        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;

        $this->db->like('Kd_Produk', $Key_Search);
        $this->db->where('Sisa_Stok !=', 0);
        $this->db->or_like('Nama', $Key_Search);
        $this->db->where('Sisa_Stok !=', 0);
        $data = $this->db->get('Tbl_Stok_Toko('.$Id_Toko.')')->result_array();
        $array = array();

        foreach ($data as $a) {
            $arr = [
                'Kd_Produk' => $a["Kd_Produk"],
                'Nama'      => $a["Nama"],
                'Satuan'    => $a["Satuan"],
                'Harga_3'   => 'Rp. ' . number_format($a["Harga_3"], 0, ',', '.'),
                'Harga_2'   => 'Rp. ' . number_format($a["Harga_2"], 0, ',', '.'),
                'Diskon'    => $a["Diskon"],
                'Sisa_Stok' => $a["Sisa_Stok"],
                'Url_Img'   => $a["Url_Img"]
            ];

            array_push($array, $arr);
        }

        $result["Status"]   = 200;
        $result['Result']   = true;
        $result['Msg']      = '';
        $result['Data']     = $array;
        echo json_encode($result);
    }

    public function SaveProduk()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $No_Transaksi   = $postedContent->No_Transaksi;
        $Kd_Produk      = $postedContent->Kd_Produk;
        $Id_User        = $postedContent->Id_User;
        $Id_Toko        = $postedContent->Id_Toko;
		$warehouse =  $this->m_pos->getIDwarehouse($Id_Toko);
		// $No_Transaksi   = 'INC/SI/G-AMP/211214/006';
        // $Kd_Produk      = 'AG20008';
        // $Id_User        = '1';
        // $Id_Toko        = '0';

        $Produk = $this->db->get_where('ta_produk', ["Kd_Produk" => $Kd_Produk])->result();

        if ($Produk) {
            $Kd_Produk = $Produk[0]->Kd_Produk;

            $CekStok = $this->cekStok($Kd_Produk, 1, $Id_Toko);

            if ($CekStok == false) {
                $result["Status"]   = 200;
                $result['Result']   = false;
                $result['Msg']      = 'Stok Tidak Cukup';
                $result['Data']     = [];
                echo json_encode($result);
                die;
            }

            $Setting = $this->db->get_where('ta_Setting', ['Id' => 6])->row_array();
            $default_Harga = 'Harga_' . $Setting['Nilai'];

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
            $Diskon = floor(($Harga * $Produk[0]->Diskon) / 100);
            $Total = $Harga - $Diskon;

            $data_rinc   = [
                'No_Transaksi'  => $No_Transaksi,
                'Kd_Produk'     => $Kd_Produk,
                'Qty'           => 1,
                'Kategori'      => 1, //Produk
                'Satuan'        => $Produk[0]->Satuan,
                'Harga_Beli'    => $Produk[0]->Harga_6,
                'Harga'         => $Harga,
                'Discount'      => $Produk[0]->Diskon,
                'Jumlah'        => $Total,
                'Min_Belanja'   => $Min_Bel,
                'Diskon_Pk'     => $Pro_K,
                'Ppn'           => 0,
                'Tax_Service'   => 0,
				'type'			=> $Produk[0]->Tipe,
                'Catatan'       => '',
				'id_warehouse'	=> $warehouse,
                'User_Input'    => $Id_User,
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $CekBelanja = $this->db->where(['Kd_Produk' => $Kd_Produk, 'No_Transaksi' => $No_Transaksi])->get('ta_rinc_transaksi')->result();

            if ($CekBelanja) {
                $result["Status"]   = 200;
                $result["Result"]   = false;
                $result['Msg']      = 'Kode Produk Sudah Terinput';
                $result["Data"]     = [];
            } else {
                $query = $this->Base_model->saveData('ta_rinc_transaksi', $data_rinc);

                if ($query == true) {
                    $result["Status"]   = 200;
                    $result["Result"]   = true;
                    $result['Msg']      = 'Simpan Data Berhasil';
                    $result["Data"]     = [];
                } else {
                    $result["Status"]   = 200;
                    $result["Result"]   = false;
                    $result['Msg']      = $this->db->error();
                    $result["Data"]     = [];
                }
            }
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "Produk Tidak Ditemukan.";
            $result["Data"]     = [];
        }

        echo json_encode($result);
    }

    public function getReceived()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
        $Tgl_Start = $postedContent->TglStart;
        $Tgl_End = $postedContent->TglEnd;
        $Status = $postedContent->Status;
        $arr = ["Received" => 1, "Waiting" => 0];

        // $query = $this->db->get_where(
        //     "ta_penerimaan",
        //     [
        //         "Id_Toko"       => $Id_Toko,
        //         "Tgl_Terima >=" => $Tgl_Start,
        //         "Tgl_Terima <=" => $Tgl_End,
        //         "Status"        => $arr[$Status]
        //     ]
        // )->result_array();

        $query = $this->db->get("Tbl_Received('" . $Id_Toko . "', '" . $Tgl_Start . "', '" . $Tgl_End . "', '" . $arr[$Status] . "')")->result_array();

        if ($query) {
            $result["Status"]   = 200;
            $result["Result"]   = true;
            $result["Msg"]      = "Data";
            $result["Data"]     = $query;
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "Penerimaan Tidak Ditemukan.";
            $result["Data"]     = [];
        }

        echo json_encode($result);
    }

    public function setReceived()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id_User = $postedContent->Id_User;
        $Id_Toko = $postedContent->Id_Toko;
        $Nomor_Dokumen = $postedContent->Nomor_Dokumen;
        $Source = $postedContent->Source;

        $where1 = ['Id_Toko' => $Id_Toko, 'No_Terima' => $Nomor_Dokumen];
        $where2 = ['Ke_Toko' => $Id_Toko, 'No_Mutasi' => $Nomor_Dokumen];
        $data   = ['Tgl_Received' => date('Y-m-d'), 'Status' => 1];

        if ($Source == "1") {
            $query = $this->Base_model->editData('ta_penerimaan', $where1, $data);
        } else if ($Source == "2") {
            $query = $this->Base_model->editData('ta_mutasi', $where2, $data);
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "Unknown Source";
            $result["Data"]     = [];
        }

        if ($query) {
            $result["Status"]   = 200;
            $result["Result"]   = true;
            $result["Msg"]      = "Data";
            $result["Data"]     = $query;
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "Penerimaan Tidak Ditemukan.";
            $result["Data"]     = [];
        }

        echo json_encode($result);
    }

    public function ChangePassword()
    {
        $postedContent = json_decode(file_get_contents("php://input"));

        $Id_User = $postedContent->Id_User;
        $Old_Pass = $postedContent->Old_Pass;
        $New_Pass = $postedContent->New_Pass;

        $dataUser = $this->db->get_where('ap_user_mobile', ['Id_User' => $Id_User])->row_array();

        if ($dataUser) {
            // Cek Old Password
            if (password_verify($Old_Pass, $dataUser['Password'])) {

                $data = [
                    'Password'      => password_hash($New_Pass, PASSWORD_DEFAULT),
                    'User_Update'   => $Id_User,
                    'Tgl_Update'    => date('Y-m-d H:i:s')
                ];
                $where = ['Id_User' => $dataUser['Id_User']];
                $query = $this->db->update('ap_user_mobile', $data, $where);

                $result["Status"]   = 200;
                $result["Result"]   = true;
                $result["Msg"]      = "Password Berhasil dirubah";
                $result["Data"]     = [];
            } else {
                $result["Status"]   = 200;
                $result["Result"]   = false;
                $result["Msg"]      = "Password Lama Salah";
                $result["Data"]     = [];
            }
        } else {
            $result["Status"]   = 200;
            $result["Result"]   = false;
            $result["Msg"]      = "User Tidak Ditemukan";
            $result["Data"]     = [];
        }

        echo json_encode($result);
    }
}
