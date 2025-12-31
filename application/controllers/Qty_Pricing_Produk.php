<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Qty_Pricing_Produk extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_qty_pricing_produk');
		$this->load->model('m_taproduk');
    }

    public function index()
    {
		// $Id_Gerai = (int) $this->input->post('Id_Gerai');
		$Id_User = (int) $this->input->post('Id_User');

		
        $dataheader['judul']    = '';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_qty_pricing_produk.js'; // 	
        $dataheader['Data']     = addMenu();
    
        $data['Menu']           = isAksi($this->uri->segment(1));
		// $data['Data']			= $this->m_data_transaksi->getDataAllTransaksi($Id_Gerai, $Id_User);

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_qty_pricing_produk', $data);
        $this->load->view('templates/footer', $datafooter);
    }

	public function getData()
	{
		$data = $this->m_qty_pricing_produk->getData();
		echo json_encode($data);
	}


	public function getLevelHargaByKode()
	{
		$kode_produk = $this->input->post('kode_produk');
		$data = $this->m_qty_pricing_produk->getLevelHargaByKode($kode_produk);

		echo json_encode([
			'status' => true,
			'data' => $data
		]);
	}

	public function getHargaByQty()
	{
		$kd_produk  = trim((string)$this->input->post('kd_produk'));
		$qty        = (int)$this->input->post('qty');
		$harga_base = preg_replace('/\D/', '', (string)$this->input->post('harga')); // optional legacy
		$harga_base = (int)$harga_base;

		if ($kd_produk === '') {
			echo json_encode([
				'status' => false,
				'msg'    => 'kd_produk kosong'
			]);
			return;
		}

		if ($qty <= 0) $qty = 1;

		// ✅ ambil HET asli dari master produk (ta_produk.Harga_6)
		$prod = $this->db->select('Harga_6')
			->from('ta_produk')
			->where('Kd_Produk', $kd_produk)
			->get()
			->row_array();

		$hargaHET = isset($prod['Harga_6']) ? (int)$prod['Harga_6'] : 0;

		// fallback terakhir kalau produk gak ketemu (sebaiknya jarang kejadian)
		if ($hargaHET <= 0) {
			$hargaHET = $harga_base > 0 ? $harga_base : 0;
		}

		// Ambil level harga lengkap (min_qty, max_qty, price_level, Harga_HET/HEN/HED)
		$levels = $this->m_qty_pricing_produk->getLevelHargaByKode($kd_produk);

		// ✅ kalau gak ada rule sama sekali, tetap kembalikan HET
		if (!$levels || count($levels) === 0) {
			echo json_encode([
				'status'      => true,
				'price_level' => 'HET',
				'final_price' => (int)$hargaHET,
				'disc'        => 0
			]);
			return;
		}

		$selected = null;

		foreach ($levels as $lv) {
			$min = (int)($lv['min_qty'] ?? 0);
			$max = $lv['max_qty'] === null ? 999999999 : (int)$lv['max_qty'];

			if ($qty >= $min && $qty <= $max) {
				$selected = $lv;
				break;
			}
		}

		// ✅ kalau qty tidak masuk rule mana pun -> balik ke HET master
		if (!$selected) {
			echo json_encode([
				'status'      => true,
				'price_level' => 'HET',
				'final_price' => (int)$hargaHET,
				'disc'        => 0
			]);
			return;
		}

		// Tentukan harga sesuai level
		$harga = 0;
		$level = strtoupper((string)($selected['price_level'] ?? ''));

		switch ($level) {
			case 'HET':
				// jika rule menyimpan Harga_HET boleh dipakai,
				// tapi kalau kosong/0 tetap fallback ke ta_produk.Harga_6
				$harga = (int)($selected['Harga_HET'] ?? 0);
				if ($harga <= 0) $harga = (int)$hargaHET;
				break;

			case 'HED':
				$harga = (int)($selected['Harga_HED'] ?? 0);
				if ($harga <= 0) $harga = (int)$hargaHET;
				break;

			case 'HEN':
				$harga = (int)($selected['Harga_HEN'] ?? 0);
				if ($harga <= 0) $harga = (int)$hargaHET;
				break;

			default:
				// level aneh -> fallback ke HET
				$level = 'HET';
				$harga = (int)$hargaHET;
				break;
		}

		echo json_encode([
			'status'      => true,
			'price_level' => $level,
			'final_price' => (int)$harga,
			'disc'        => 0
		]);
	}

	public function import_harga()
	{
		$upload_path = '././file/excel/';
		$result = [];

		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0755, true);
			file_put_contents($upload_path . 'index.html', '<!DOCTYPE html><html><body>403 Forbidden</body></html>');
		}

		$config['upload_path']   = $upload_path;
		$config['allowed_types'] = 'xls|xlsx|csv';
		$config['max_size']      = 2000;
		$config['encrypt_name']  = true;

		include APPPATH . 'third_party/PHPExcel.php';
		$this->upload->initialize($config);

		if (empty($_FILES['excel_file']['name'])) {
			echo json_encode([
				'Status'    => false,
				'Msg'       => 'File Excel tidak ditemukan',
				'MsgUpload' => ''
			]);
			return;
		}

		if (!$this->upload->do_upload('excel_file')) {
			echo json_encode([
				'Status'    => false,
				'Msg'       => strip_tags($this->upload->display_errors()),
				'MsgUpload' => ''
			]);
			return;
		}

		$upload    = $this->upload->data();
		$file_path = $upload_path . $upload['file_name'];

		try {
			// Reader excel 2007 (xlsx). Kalau kamu juga upload xls, bisa tambah fallback reader.
			$excelreader = new PHPExcel_Reader_Excel2007();
			$loadexcel   = $excelreader->load($file_path);
			$sheet       = $loadexcel->getActiveSheet()->toArray(null, true, true, true);
		} catch (Exception $e) {
			@unlink($file_path);
			echo json_encode([
				'Status'    => false,
				'Msg'       => 'Gagal membaca file Excel: ' . $e->getMessage(),
				'MsgUpload' => ''
			]);
			return;
		}

		$username = $this->session->userdata['logged_in']['Username'] ?? 'super';

		$inserted = 0;
		$updated  = 0;
		$skipped  = 0;
		$invalid  = 0;
		$notFoundProduk = 0;

		$this->db->trans_start();

		foreach ($sheet as $index => $row) {
			$kd_produk_raw = trim($row['A'] ?? '');
			$min_qty_raw   = $row['B'] ?? null;
			$max_qty_raw   = $row['C'] ?? null;
			$level_raw     = $row['D'] ?? '';

			// skip baris kosong total
			if ($kd_produk_raw === '' && $min_qty_raw === null && $max_qty_raw === null && trim($level_raw) === '') {
				continue;
			}

			// skip header
			if (strcasecmp($kd_produk_raw, 'kd_product') === 0 || strcasecmp($kd_produk_raw, 'kd_produk') === 0) {
				continue;
			}

			$kd_produk   = $kd_produk_raw;
			$min_qty     = (int)($min_qty_raw ?? 0);
			$max_qty_in  = ($max_qty_raw === null || $max_qty_raw === '' ? null : (int)$max_qty_raw);
			$price_level = strtoupper(trim($level_raw));

			// Validasi dasar
			if ($kd_produk === '' || $price_level === '' || $min_qty < 0) {
				$invalid++;
				continue;
			}

			if ($max_qty_in !== null && $max_qty_in > 0 && $max_qty_in < $min_qty) {
				$invalid++;
				continue;
			}

			// Normalisasi max_qty: jika 0 atau <=0 anggap NULL (open-ended)
			$max_qty = ($max_qty_in !== null && $max_qty_in > 0) ? $max_qty_in : null;

			// =========================
			// 1) CEK MASTER PRODUK
			// =========================
			// ⚠️ GANTI nama tabel/kolom sesuai DB kamu
			// Contoh: ta_produk.kd_produk
			$produk = $this->db->select('kd_produk')
				->from('ta_produk')
				->where('kd_produk', $kd_produk)
				->limit(1)
				->get()
				->row();

			if (!$produk) {
				// kalau kamu mau “auto create” produk, bisa ditambah logic lain
				$notFoundProduk++;
				continue;
			}

			// =========================
			// 2) CEK EXISTING by kd_produk + price_level
			// =========================
			$existing = $this->db->from('ta_produk_qty_pricing')
				->where([
					'kd_produk'   => $kd_produk,
					'price_level' => $price_level,
					'deleted'     => 0
				])
				->order_by('id', 'DESC')
				->limit(1)
				->get()
				->row_array();

			if ($existing) {
				// =========================
				// 3) Kalau sudah ada → UPDATE min/max (biar tidak duplicate)
				// =========================
				$oldMin = (int)($existing['min_qty'] ?? 0);
				$oldMax = ($existing['max_qty'] === null ? null : (int)$existing['max_qty']);

				// kalau sama persis, skip
				if ($oldMin === $min_qty && $oldMax === $max_qty) {
					$skipped++;
					continue;
				}

				$this->db->where('id', (int)$existing['id']);
				$this->db->update('ta_produk_qty_pricing', [
					'min_qty'     => $min_qty,
					'max_qty'     => $max_qty,
					'updated_at'  => date('Y-m-d H:i:s'),
					'updated_by'  => $username
				]);

				$updated++;
				continue;
			}

			// =========================
			// 4) Kalau belum ada → INSERT baru
			// =========================
			$this->db->insert('ta_produk_qty_pricing', [
				'kd_produk'   => $kd_produk,
				'min_qty'     => $min_qty,
				'max_qty'     => $max_qty,
				'price_level' => $price_level,
				'created_at'  => date('Y-m-d H:i:s'),
				'created_by'  => $username,
				'deleted'     => 0
			]);

			$inserted++;
		}

		$this->db->trans_complete();

		@unlink($file_path);

		if ($this->db->trans_status() === false) {
			echo json_encode([
				'Status'    => false,
				'Msg'       => 'Gagal import: transaksi database rollback.',
				'MsgUpload' => ''
			]);
			return;
		}

		echo json_encode([
			'Status'    => true,
			'Msg'       => "Import selesai. Insert: {$inserted}, Update: {$updated}, Skip: {$skipped}, Invalid: {$invalid}, Produk Not Found: {$notFoundProduk}.",
			'MsgUpload' => ''
		]);
	}

}
