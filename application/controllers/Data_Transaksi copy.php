<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_Transaksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_data_transaksi');
    }

    public function index()
    {
        $dataheader['judul']    = 'Data Transaksi';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_data_transaksi.js?v=1.0.6'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_data_transaksi', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    // public function getData()
    // {
    //     $Dari = $this->input->post('Dari');
    //     $Sampai = $this->input->post('Sampai');
    //     $Status = $this->input->post('Status');
	// 	$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		

    //     // $data = $this->m_data_transaksi->getData($Dari, $Sampai, $Status);
    //     $sp = "[dbo].[ExportHarian] ?, ?, ?, ?";
    //     $params = array(
    //         'Tgl_Start' => $Dari,
    //         'Tgl_End' => $Sampai,
    //         'Status' => $Status,
	// 		'id_gerai' => $id_gerai
    //     );
    //     $data = $this->db->query($sp, $params)->result();

    //     echo json_encode($data);
    // }

	public function getData()
	{
		$Dari    = $this->input->post('Dari');
		$Sampai  = $this->input->post('Sampai');
		$Status  = 1;
		$id_gerai = 0;

		// Pastikan format tanggal yang dikirim ke SQL sesuai dengan yang dipakai di database
		// Misal input dari form: 25/11/2025 → ubah ke 2025-11-25
		// Jika input sudah Y-m-d bisa skip bagian ini
		// $Dari   = date('Y-m-d', strtotime($Dari));
		// $Sampai = date('Y-m-d', strtotime($Sampai));

		$sql = "
			SELECT 
				A.No_Transaksi, 
				A.Tgl_Transaksi,
				A.Cashback, 
				I.nama_gerai, 
				A.Id_Customer, 
				D.Nama_Karyawan, 
				C.Nama AS Nama_Customer, 
				C.No_Telp AS No_Telp_Customer, 
				A.Keterangan, 
				E.Nama_Pembayaran, 
				A.Kode_Bank,  
				I.kd_gerai, 
				I.kd_customer,
				J.nama_warehouse AS warehouse,
				ROW_NUMBER() OVER (PARTITION BY B.No_Transaksi ORDER BY B.Kd_Produk) AS Nomor, 
				B.Kd_Produk, 
				G.Barcode, 
				G.Nama AS Nama_Produk,
				B.Qty, 
				B.Satuan, 
				B.Harga, 
				B.Discount, 
				B.type, 
				B.Jumlah, 
				B.Diskon_Pk, 
				B.Min_Belanja, 
				H.Total_Belanja, 
				A.diskon_het AS Diskon_Faktur, 
				A.nominal_voucher, 
				A.no_voucher, 
				A.sumber_voucher, 
				(H.Total_Belanja - (H.Total_Belanja * A.diskon_het / 100) - A.nominal_voucher) AS Total_After_Disc_Voucher,
				-- Modified Promo Feature 1.0
				B.Discount2,
				K.total_potongan_faktur, 
				K.grand_total, 
				K.total_potangan_keseluruhan, 
				K.potongan_disc_het, 
				K.potongan_voucher, 
				K.catatan_voucher
			FROM ta_transaksi A 
			INNER JOIN ta_rinc_transaksi B 
				ON A.No_Transaksi = B.No_Transaksi 
			LEFT JOIN ta_customer C 
				ON A.Id_Customer = C.Id 
			LEFT JOIN ta_karyawan D 
				ON A.Id_Karyawan = D.Id_Karyawan 
			LEFT JOIN ref_pembayaran E 
				ON A.Kd_Pembayaran = E.Kd_Pembayaran 
			LEFT JOIN ta_produk G 
				ON B.Kd_Produk = G.Kd_Produk 
			LEFT JOIN tb_gerai I 
				ON A.id_gerai = I.id_gerai 
			LEFT JOIN tb_warehouse J 
				ON J.id = B.id_warehouse 
			LEFT JOIN (
				SELECT 
					No_Transaksi, 
					SUM(Jumlah) AS Total_Belanja
				FROM ta_rinc_transaksi
				GROUP BY No_Transaksi
			) H 
				ON A.No_Transaksi = H.No_Transaksi 
			LEFT JOIN (
				SELECT 
					A.No_Transaksi, 
					SUM(E.total) AS sub_total_after_discount, 
					SUM(E.potongan) AS potongan_after_discount
				FROM ta_rinc_transaksi A
				CROSS APPLY dbo.Get_Disc(A.Harga * A.Qty, A.Discount2) E
				GROUP BY A.No_Transaksi
			) M 
				ON M.No_Transaksi = A.No_Transaksi
			CROSS APPLY dbo.Get_Potongan_Voucher(
				A.No_Transaksi, 
				M.sub_total_after_discount, 
				M.potongan_after_discount
			) K
			WHERE 
				A.Tgl_Transaksi BETWEEN ? AND ?
				AND A.Status = ?
				AND A.id_gerai = ?
			ORDER BY 
				A.Tgl_Transaksi ASC
		";

		$binds = array($Dari, $Sampai, $Status, $id_gerai);

		$data = $this->db->query($sql, $binds)->result();

		echo json_encode($data);
	}


    public function getDetail()
    {

        $No_Transaksi = $this->input->post('No_Transaksi');

        $data = $this->m_data_transaksi->getDataDetail($No_Transaksi);
        echo json_encode($data);
    }

    public function ExportExcel()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'ExportHarian'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_End'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReportDownload('29'); // "Nama File", "Format Report"
    }
}
