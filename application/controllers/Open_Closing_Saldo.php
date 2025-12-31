<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Open_Closing_Saldo extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_open_closing_saldo');
    }

    public function index()
    {
		// $Id_Gerai = (int) $this->input->post('Id_Gerai');
		$Id_User = (int) $this->input->post('Id_User');

		
        $dataheader['judul']    = '';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_open_close_saldo.js'; // 	
        $dataheader['Data']     = addMenu();
    
        $data['Menu']           = isAksi($this->uri->segment(1));
		// $data['Data']			= $this->m_data_transaksi->getDataAllTransaksi($Id_Gerai, $Id_User);

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_open_closing_saldo', $data);
        $this->load->view('templates/footer', $datafooter);
    }

	public function getData()
    {
        $data = $this->m_open_closing_saldo->getData();
        echo json_encode($data);
    }

	public function saveData()
	{
		// Ambil data dari request POST
		$tgl_transaksi = $this->input->post('tgl_transaksi');
		$saldo_awal = $this->input->post('saldo_awal');
		$saldo_akhir = 0;
		// $id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		$id_user = $this->session->userdata['logged_in']['Id_User'];

		// Validasi data
		if (empty($tgl_transaksi) || empty($saldo_awal)) {
			echo json_encode(['Msg' => 'Lengkapi Data', 'Status' => false]);
			return;
		}

		// Cek apakah ada transaksi dengan status OPEN dan deleted = 0
		$cekStatusOpen = $this->db->get_where('tbl_open_closing_kas', [
			'status' => 'OPEN',
			'deleted' => 0
			// 'id_gerai' => $id_gerai
		])->row_array();
		

		if ($cekStatusOpen) {
			echo json_encode(['Msg' => 'Masih ada transaksi dengan status OPEN!', 'Status' => false]);
			return;
		}

		// Cek apakah tanggal transaksi sudah ada di database dengan deleted = 0
		$cekTanggal = $this->db->get_where('tbl_open_closing_kas', [
			'tgl_transaksi' => $tgl_transaksi,
			// 'id_gerai' => $id_gerai,
			'deleted' => 0
		])->row_array();
		

		if ($cekTanggal) {
			echo json_encode(['Msg' => 'Tanggal Transaksi Sudah Ada', 'Status' => false]);
			return;
		}

		// Persiapkan data untuk disimpan
		$data = [
			// 'id_gerai' => $id_gerai,
			'tgl_transaksi' => htmlspecialchars($tgl_transaksi),
			'saldo_awal' => htmlspecialchars($saldo_awal),
			'saldo_akhir' => htmlspecialchars($saldo_akhir),
			'status' => 'OPEN',
			'created_by' => $id_user,
			'created_at' => date('Y-m-d H:i:s'),
			'deleted' => 0
		];

		// Simpan ke database
		$query = $this->db->insert('tbl_open_closing_kas', $data);

		if ($query) {
			echo json_encode(['Msg' => 'Save Success', 'Status' => true]);
		} else {
			echo json_encode(['Msg' => 'Database Error: ' . $this->db->error()['message'], 'Status' => false]);
		}
	}


	public function getEditData()
	{
		$Id = $this->input->post('Id');

		if (!is_numeric($Id) || empty($Id)) {
			echo json_encode(['Msg' => 'ID tidak valid', 'Status' => false]);
			return;
		}

		$this->db->select("A.*");
		$this->db->from('tbl_open_closing_kas A');
		$this->db->where('A.id', (int) $Id); // Pastikan ID dikonversi ke integer

		$result = $this->db->get()->result_array();

		echo json_encode($result);
	}


	public function editData()
	{
		// Ambil data dari request POST
		$id = $this->input->post('id');
		$tgl_transaksi = $this->input->post('tgl_transaksi');
		$saldo_awal = $this->input->post('saldo_awal');
		$saldo_akhir = $this->input->post('saldo_akhir');
	
		// Cek apakah ID yang akan diupdate ada di database
		$cekData = $this->db->get_where('tbl_open_closing_kas', ['id' => $id])->row_array();

		if (!$cekData) {
			echo json_encode(['Msg' => 'Data Tidak Ditemukan', 'Status' => false]);
			return;
		}

		// Cek apakah tanggal transaksi sudah digunakan oleh entry lain
		$cekTanggal = $this->db->get_where('tbl_open_closing_kas', [
			'tgl_transaksi' => $tgl_transaksi,
			// 'id_gerai' => $cekData['id_gerai'],
			'id !=' => $id,
			'deleted' => 0
		])->row_array();
		

		if ($cekTanggal) {
			echo json_encode(['Msg' => 'Tanggal Transaksi Sudah Ada', 'Status' => false]);
			return;
		}

		// Persiapkan data untuk update
		$data = [
			'tgl_transaksi' => htmlspecialchars($tgl_transaksi),
			'saldo_awal' => htmlspecialchars($saldo_awal),
			'saldo_akhir' => htmlspecialchars($saldo_akhir),
			'status' => 'OPEN',
			'updated_by' => $this->session->userdata['logged_in']['Id_User'],
			'updated_at' => date('Y-m-d H:i:s')
		];

		// Update data di database
		$this->db->where('id', $id);
		$query = $this->db->update('tbl_open_closing_kas', $data);

		if ($query) {
			echo json_encode(['Msg' => 'Update Success', 'Status' => true]);
		} else {
			echo json_encode(['Msg' => 'Database Error: ' . $this->db->error()['message'], 'Status' => false]);
		}
	}

	public function closeTransaksi()
	{
		$id = $this->input->post('id');

		if (!is_numeric($id) || empty($id)) {
			echo json_encode(['Msg' => 'ID tidak valid', 'Status' => false]);
			return;
		}

		// Ambil data open transaksi
		$openData = $this->db->get_where('tbl_open_closing_kas', ['id' => $id])->row_array();

		if (!$openData) {
			echo json_encode(['Msg' => 'Transaksi tidak ditemukan', 'Status' => false]);
			return;
		}

		$tglTransaksi = $openData['tgl_transaksi']; // format: Y-m-d
		$saldoAwal = $openData['saldo_awal'];

		// Subquery untuk menghitung total_jumlah, diskon_price, dan final_price per transaksi
		$subQuery = "(SELECT 
						tt.no_transaksi,
						SUM(tr.jumlah) AS total_jumlah,
						CASE 
							WHEN tt.diskon_het = 0 THEN 0
							ELSE SUM(tr.jumlah) * (tt.diskon_het / 100.0)
						END AS diskon_price,
						(SUM(tr.jumlah) - (SUM(tr.jumlah) * (tt.diskon_het / 100.0))) AS final_price
					FROM ta_transaksi tt
					INNER JOIN ta_rinc_transaksi tr ON tt.no_transaksi = tr.no_transaksi
					WHERE CAST(tt.Tgl_Transaksi AS DATE) = '$tglTransaksi'
						AND tt.status = 1
					GROUP BY tt.no_transaksi, tt.diskon_het)";

		$this->db->select("SUM(final_price) AS total_penjualan");
		$this->db->from($subQuery . " AS r");
		$query = $this->db->get()->row_array();

		$totalPenjualan = $query['total_penjualan'] ?? 0;
		$saldoAkhir = $saldoAwal + $totalPenjualan;

		// Update status dan saldo akhir
		$this->db->where('id', $id);
		$update = $this->db->update('tbl_open_closing_kas', [
			'status' => 'CLOSE',
			'saldo_akhir' => $saldoAkhir,
			'updated_by' => $this->session->userdata['logged_in']['Id_User'],
			'updated_at' => date('Y-m-d H:i:s')
		]);

		if ($update) {
			echo json_encode(['Msg' => 'Transaksi berhasil ditutup, Jangan Lupa Settlement Harian Ya', 'Status' => true]);
		} else {
			echo json_encode(['Msg' => 'Terjadi kesalahan saat menutup transaksi', 'Status' => false]);
		}
	}
	



	public function deleteData()
	{
		$array = $this->input->post('array');

		if (empty($array) || !is_array($array)) {
			echo json_encode(['Msg' => 'Data tidak valid', 'Status' => false]);
			return;
		}

		$this->db->where_in('id', $array);
		$update = $this->db->update('tbl_open_closing_kas', [
			'deleted' => 1,
			'updated_by' => $this->session->userdata['logged_in']['Id_User'],
			'updated_at' => date('Y-m-d H:i:s')
		]);

		if ($update) {
			echo json_encode(['Msg' => 'Data berhasil dihapus (soft delete)', 'Status' => true]);
		} else {
			echo json_encode(['Msg' => 'Database Error: ' . $this->db->error()['message'], 'Status' => false]);
		}
	}
}
