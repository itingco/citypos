<?php

use Mpdf\Utils\Arrays;

defined('BASEPATH') or exit('No direct script access allowed');

class Promo_New extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('m_promo_new');
		$this->load->model('m_tbl_produk');
		$this->load->helper('date');
	}

	public function index()
	{
		$dataheader['judul']    = 'Master Promo';
		$dataheader['css']      = ''; // 
		$datafooter['js']       = 's_promo_new.js'; // 
		$dataheader['Data']     = addMenu();

		$data['Satuan']         = $this->db->get('ref_satuan')->result_array();
		// $data['Produk']         = $this->db->get('ta_produk')->result_array();
		$data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();
		// $data['Tipe']           = $this->m_promo->getTipe();
		// $data['Merek']          = $this->m_promo->getMerek();
		$data['Menu']           = isAksi($this->uri->segment(1));

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_promo_new', $data);
		$this->load->view('templates/footer', $datafooter);
	}

	public function addPromo()
	{
		$dataheader['judul']    = 'Buat Promo';
		$dataheader['css']      = ''; // 
		$datafooter['js']       = 's_add_promo.js'; // 
		$dataheader['Data']     = addMenu();


		// $data['Produk']         = $this->db->get('ta_produk')->result_array();
		$data['Menu']           = isAksi($this->uri->segment(1));

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_add_promo', $data);
		$this->load->view('templates/footer', $datafooter);
	}

	public function savePromo()
	{
		$this->form_validation->set_rules('jenis_promo', 'jenis_promo', 'required');
		$this->form_validation->set_rules('periode_from', 'periode_from', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];

			$data = [
				'jenis_promo'		=>  htmlspecialchars($this->input->post('jenis_promo')),
				'periode_from'		=>  htmlspecialchars($this->input->post('periode_from')),
				'periode_to'		=>  htmlspecialchars($this->input->post('periode_to')),
				'keterangan'		=>  htmlspecialchars($this->input->post('keterangan_promo')),
				'created_by'		=> $user_id,
				'created_at'		=> date('Y-m-d H:i:s')
			];

			try {
				$query = $this->m_promo_new->storePromo($data);

				if ($query) {
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = [
						'promo_id' => (int)$this->db->insert_id()
					];
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function editPromo()
	{
		$this->form_validation->set_rules('jenis_promo', 'jenis_promo', 'required');
		$this->form_validation->set_rules('periode_from', 'periode_from', 'required');
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_id = htmlspecialchars($this->input->post('promo_id'));

			$data = [
				'jenis_promo'		=>  htmlspecialchars($this->input->post('jenis_promo')),
				'periode_from'		=>  htmlspecialchars($this->input->post('periode_from')),
				'periode_to'		=>  htmlspecialchars($this->input->post('periode_to')),
				'keterangan'		=>  htmlspecialchars($this->input->post('keterangan_promo')),
				'updated_by'		=> $user_id,
				'updated_at'		=> date('Y-m-d H:i:s')
			];

			$where = [
				'id' => $promo_id
			];

			try {
				$query = $this->m_promo_new->updatePromo($data, $where);
				if ($query) {
					$promo_data = $this->m_promo_new->getPromo(['id' => $promo_id]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promo_data;
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function getAllPromo()
	{
		$condition = [
			'deleted_at' => null,
			'deleted_by' => null
		];
		$data = $this->m_promo_new->getPromos($condition);
		$result['success'] = true;
		$result['data'] = $data;
		echo json_encode($result);
	}

	public function savePromoItem()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');
		$this->form_validation->set_rules('item_code', 'item_code', 'required');
		$this->form_validation->set_rules('min_qty', 'min_qty', 'required');
		$this->form_validation->set_rules('jenis_diskon', 'jenis_diskon', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];

			$data = [
				'promo_id'		=>  htmlspecialchars($this->input->post('promo_id')),
				'item_code'		=>  htmlspecialchars($this->input->post('item_code')),
				'min_qty'		=>  htmlspecialchars($this->input->post('min_qty')),
				'jenis_diskon'		=>  htmlspecialchars($this->input->post('jenis_diskon')),
				'created_by'		=> $user_id,
				'created_at'		=> date('Y-m-d H:i:s')
			];

			try {
				$query = $this->m_promo_new->storePromoItem($data);

				if ($query) {
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = [
						'promo_item_id' => (int)$this->db->insert_id()
					];
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function editPromoItem()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');
		$this->form_validation->set_rules('item_code', 'item_code', 'required');
		$this->form_validation->set_rules('min_qty', 'min_qty', 'required');
		$this->form_validation->set_rules('jenis_diskon', 'jenis_diskon', 'required');
		$this->form_validation->set_rules('promo_item_id', 'promo_item_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_item_id = htmlspecialchars($this->input->post('promo_item_id'));

			$data = [
				'promo_id'		=>  htmlspecialchars($this->input->post('promo_id')),
				'item_code'		=>  htmlspecialchars($this->input->post('item_code')),
				'min_qty'		=>  htmlspecialchars($this->input->post('min_qty')),
				'jenis_diskon'		=>  htmlspecialchars($this->input->post('jenis_diskon')),
				'updated_by'		=> $user_id,
				'updated_at'		=> date('Y-m-d H:i:s')
			];

			$condition = [
				'id' => $promo_item_id
			];

			try {
				$query = $this->m_promo_new->updataPromoItem($data, $condition);

				if ($query) {
					$promoItemData = $this->m_promo_new->getPromoItem(['id' => $promo_item_id]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promoItemData;
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function deletePromoItem()
	{
		$this->form_validation->set_rules('promo_item_id', 'promo_item_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_item_id = htmlspecialchars($this->input->post('promo_item_id'));

			$data = [
				'deleted_by'		=> $user_id,
				'deleted_at'		=> date('Y-m-d H:i:s')
			];

			$condition = [
				'id' => $promo_item_id
			];

			$condition2 = [
				'promo_item_id' => $promo_item_id
			];

			try {
				$query = $this->m_promo_new->updataPromoItem($data, $condition);
				$query2 = $this->m_promo_new->updatePromoItemDetail($data, $condition2);

				if ($query) {
					$promoItemData = $this->m_promo_new->getPromoItem(['id' => $promo_item_id]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promoItemData;
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function savePromoItemDetail()
	{
		$this->form_validation->set_rules('promo_item_id', 'promo_item_id', 'required');


		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];

			$data = [
				'promo_item_id' 		=> htmlspecialchars($this->input->post('promo_item_id')),
				'discount_percentage' 	=> htmlspecialchars($this->input->post('discount_percentage')),
				'item_code'				=> htmlspecialchars($this->input->post('item_code')),
				'qty'					=> htmlspecialchars($this->input->post('qty')),
				'item_name'					=> htmlspecialchars($this->input->post('item_name')),
				'created_by'			=> $user_id,
				'created_at'			=> date('Y-m-d H:i:s')
			];

			try {
				$query = $this->m_promo_new->storePromoItemDetail($data);

				if ($query) {
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = [
						'promo_item_detail_id' => (int)$this->db->insert_id()
					];
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function editPromoItemDetail()
	{
		$this->form_validation->set_rules('promo_item_detail_id', 'promo_item_detail_id', 'required');
		$this->form_validation->set_rules('promo_item_id', 'promo_item_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_item_detail_id = htmlspecialchars($this->input->post('promo_item_detail_id'));

			$data = [
				'promo_item_id' 		=> htmlspecialchars($this->input->post('promo_item_id')),
				'discount_percentage' 	=> htmlspecialchars($this->input->post('discount_percentage')),
				'item_code'				=> htmlspecialchars($this->input->post('item_code')),
				'qty'					=> htmlspecialchars($this->input->post('qty')),
				'updated_by'			=> $user_id,
				'updated_at'			=> date('Y-m-d H:i:s')
			];

			$condition = [
				'id' => $promo_item_detail_id
			];

			try {
				$query = $this->m_promo_new->updatePromoItemDetail($data, $condition);

				if ($query) {
					$promoItemDetailData = $this->m_promo_new->getPromoItemDetail(['promo_item_id' => $data['promo_item_id']]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promoItemDetailData;
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function getPromoItemDetail()
	{
		$promo_item_id = htmlspecialchars($this->input->post('promo_item_id'));

		$condition = [
			'promo_item_id' => $promo_item_id,
			'deleted_at'	=> null,
			'deleted_by'	=> null
		];

		$data = $this->m_promo_new->getPromoItemDetail($condition);

		$result['success'] = true;
		$result['message'] = 'Berhasil';
		$result['data'] = $data;

		echo json_encode($result);
	}

	public function deleteAllItem()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');
		$this->form_validation->set_rules('item_code', 'item_code', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			try {

				$promo_id = htmlspecialchars($this->input->post('promo_id'));
				$item_code = htmlspecialchars($this->input->post('item_code'));
				$promoItems = $this->m_promo_new->getPromoItems(['promo_id' => $promo_id, 'item_code' => $item_code]);

				// echo json_encode($promoItems);

				foreach ($promoItems as $key => $item) {
					$user_id = $this->session->userdata['logged_in']['Id_User'];
					$data = [
						'deleted_by'		=> $user_id,
						'deleted_at'		=> date('Y-m-d H:i:s')
					];
					$deleteDetail = $this->m_promo_new->updatePromoItemDetail($data, ['promo_item_id' => $item->id]);
					if ($deleteDetail) {
						$deleteItem = $this->m_promo_new->updataPromoItem($data, ['id' => $item->id]);
					}
				}

				$result['success'] = true;
				$result['message'] = 'Berhasil';
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}
	public function savePromoItemDetailItem()
	{
		$this->form_validation->set_rules('promo_item_id', 'promo_item_id', 'required');
		$this->form_validation->set_rules('item_code', 'item_code', 'required');


		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];

			$data = [
				'promo_item_id' 		=> htmlspecialchars($this->input->post('promo_item_id')),
				'discount_percentage' 	=> htmlspecialchars($this->input->post('discount_percentage')),
				'item_code'				=> htmlspecialchars($this->input->post('item_code')),
				'qty'					=> htmlspecialchars($this->input->post('qty')),
				'created_by'			=> $user_id,
				'created_at'			=> date('Y-m-d H:i:s')
			];

			try {
				$query = $this->m_promo_new->storePromoItemDetail($data);

				if ($query) {
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = [
						'promo_item_detail_id' => (int)$this->db->insert_id()
					];
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function deletePromoItemDetail()
	{
		$this->form_validation->set_rules('promo_item_detail_id', 'promo_item_detail_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_item_detail_id = htmlspecialchars($this->input->post('promo_item_detail_id'));

			$data = [
				'deleted_by'		=> $user_id,
				'deleted_at'		=> date('Y-m-d H:i:s')
			];

			$condition = [
				'id' => $promo_item_detail_id
			];
			try {
				$query = $this->m_promo_new->updatePromoItemDetail($data, $condition);

				if ($query) {
					$promoItemDetailData = $this->m_promo_new->getPromoItemDetail(['id' => $promo_item_detail_id]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promoItemDetailData[0];
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function setActive()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');
		$this->form_validation->set_rules('status', 'status', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$user_id = $this->session->userdata['logged_in']['Id_User'];
			$promo_id = htmlspecialchars($this->input->post('promo_id'));
			$status = htmlspecialchars($this->input->post('status'));

			$data = [
				'isActive'			=> $status,
				'updated_by'		=> $user_id,
				'updated_at'		=> date('Y-m-d H:i:s')
			];

			$condition = [
				'id' => $promo_id
			];
			try {
				$query = $this->m_promo_new->updatePromo($data, $condition);

				if ($query) {
					$promoData = $this->m_promo_new->getPromo(['id' => $promo_id]);
					$result['success'] = true;
					$result['message'] = 'Berhasil';
					$result['data']	   = $promoData;
				} else {
					$result['success'] = false;
					$result['message'] = 'Gagal';
				}
			} catch (\Throwable $th) {
				$result['success'] = false;
				$result['message'] = $th->getMessage();
			}
		}
		echo json_encode($result);
	}

	public function detail($id)
	{
		$dataheader['judul']    = 'Detail Promo';
		$dataheader['css']      = ''; // 
		$datafooter['js']       = 's_add_promo.js'; // 
		$dataheader['Data']     = addMenu();


		// $data['Produk']         = $this->db->get('ta_produk')->result_array();
		$data['Menu']           = isAksi($this->uri->segment(1));

		$this->load->view('templates/header', $dataheader);
		$this->load->view('page/v_add_promo', $data);
		$this->load->view('templates/footer', $datafooter);
	}

	public function getPromoById()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');

		if ($this->form_validation->run() == false) {
			$result['message']       = 'Lengkapi Data';
			$result['success']    = false;
		} else {
			$promo_id = htmlspecialchars($this->input->post('promo_id'));
			$promo = $this->m_promo_new->getPromo([
				'id' => $promo_id,
				'deleted_at' => null,
				'deleted_by' => null
			]);
			if ($promo) {
				$promo_item = $this->m_promo_new->getPromoItems([
					'promo_id' => $promo->id,
					'deleted_at' => null,
					'deleted_by' => null
				]);
				if ($promo_item) {
					// $promo_item =  array_map(function($n, $key) use($promo_item){
					// 	if($key != 0){
					// 		if($n->item_code === $promo_item[$key - 1]){
					// 			$m = [
					// 				'item_code' => $n->item_code,
					// 				'item_name'	=> 'test_name',
					// 			];
					// 		}
					// 	}
					// }, $promo_item, array_keys($promo_item));
					// $promo->items = $promo_item;
					$arr = array();
					foreach ($promo_item as $key => $el) {
						if ($key !== 0) {
							if ($el->item_code === $promo_item[$key - 1]->item_code) {
								array_map(function ($n, $key) use ($el) {
									if ($n->item_code === $el->item_code) {
										$temp2 = new stdClass();
										$temp2->min_qty = $el->min_qty;
										$temp2->jenis_diskon = $el->jenis_diskon;
										$temp2->promo_item_id = $el->id;
										array_push($n->diskons, $temp2);
									}
									return $n;
								}, $arr, array_keys($arr));
							} else {
								$temp1 = new stdClass();
								$temp1->item_code = $el->item_code;
								$temp1->item_name = $this->m_tbl_produk->getProdukByItemCode($el->item_code)->Nama;
								$temp2 = new stdClass();
								$temp2->min_qty = $el->min_qty;
								$temp2->jenis_diskon = $el->jenis_diskon;
								$temp2->promo_item_id = $el->id;
								$temp1->diskons[] = $temp2;

								array_push($arr, $temp1);
							}
						} else {
							// $temp1 = [
							// 	'item_code' => $el->item_code,
							// 	'item_name' => 'test_name',
							// 	'diskons'	=> [
							// 		[
							// 			'min_qty' => $el->min_qty,
							// 			'jenis_diskon'	=> $el->jenis_diskon,
							// 			'promo_item_id'	=> $el->id
							// 		]
							// 	]
							// ];

							$temp1 = new stdClass();
							$temp1->item_code = $el->item_code;
							$temp1->item_name = $this->m_tbl_produk->getProdukByItemCode($el->item_code)->Nama;
							$temp2 = new stdClass();
							$temp2->min_qty = $el->min_qty;
							$temp2->jenis_diskon = $el->jenis_diskon;
							$temp2->promo_item_id = $el->id;
							$temp1->diskons[] = $temp2;

							array_push($arr, $temp1);
						}
					}
					$promo->items = $arr;
				}
				$result['success'] = true;
				$result['message'] = 'Berhasil';
				$result['data'] = $promo;
			} else {
				$result['success'] = false;
				$result['message'] = 'Data Tidak Ditemukan';
			}
		}
		echo json_encode($result);
	}

	public function ImportData()
	{
		$this->form_validation->set_rules('promo_id', 'promo_id', 'required');
		$user_id = $this->session->userdata['logged_in']['Id_User'];

		$config['upload_path']      = '././file/excel/';
		$config['allowed_types']    = 'xls|csv|xlsx';
		$config['max_size']         = 2000;
		$config['encrypt_name']     = true;

		// Load plugin PHPExcel nya
		include APPPATH . 'third_party/PHPExcel.php';

		if ($this->form_validation->run() == false) {
			$result['Msg']          = 'No Penerimaan Tidak Ditemukan';
			$result['MsgUpload']    = '';
			$result['Status']       = false;
		} else {
			$this->upload->initialize($config);
			$promo_id =  htmlspecialchars($this->input->post('promo_id'));
			// Cek File
			if (!empty($_FILES['file_rinc']['name'])) {
				// Cek Status Upload File
				if (!$this->upload->do_upload("file_rinc")) {
					$result['message']          = $this->upload->display_errors();
					$result['MsgUpload']    = '';
					$result['success']       = false;
					echo json_encode($result);
					die;
				} else {
					$data_upload = $this->upload->data();

					$excelreader    = new PHPExcel_Reader_Excel2007();
					$loadexcel      = $excelreader->load('././file/excel/' . $data_upload['file_name']); // Load file yang telah diupload ke folder excel
					$sheet          = $loadexcel->getActiveSheet()->toArray(null, true, true, true);

					$data = array();
					$count = 0;
					$numrow = 1;
					foreach ($sheet as $key => $row) {
						if ($key !== 1) {
							$item_code = $row['B'];
							$discounts = explode(';', $row['C']);
							foreach ($discounts as $key => $discount) {
								$parts = explode(':', $discount);
								if ($parts[0] !== '') {
									if ($parts[0] === 'percentage') {
										$jenis_diskon = 'persen';
										$discount_item_code = '';
										$discount_item_qty = 0;
										$discount_percentage = $parts[2];
										$min_qty = $parts[1];
									} else {
										$jenis_diskon = 'get_item';
										$discount_item_code = $parts[0];
										$discount_item_qty = $parts[1];
										$discount_percentage = 0;
										$min_qty = $parts[1];
									}


									$data_promo_item = [
										'promo_id'		=>  $promo_id,
										'item_code'		=>  $item_code,
										'min_qty'		=>  $min_qty,
										'jenis_diskon'		=>  $jenis_diskon,
										'created_by'		=> $user_id,
										'created_at'		=> date('Y-m-d H:i:s')
									];

									$this->m_promo_new->storePromoItem($data_promo_item);
									$promo_item_id = $this->db->insert_id();

									$data_promo_item_detail = [
										'promo_item_id' 		=> $promo_item_id,
										'discount_percentage' 	=> $discount_percentage,
										'item_code'				=> $discount_item_code,
										'qty'					=> $discount_item_qty,
										'item_name'				=> $discount_item_code !== '' ? $this->m_tbl_produk->getProdukByItemCode($discount_item_code)->Nama : '',
										'created_by'			=> $user_id,
										'created_at'			=> date('Y-m-d H:i:s')
									];

									$this->m_promo_new->storePromoItemDetail($data_promo_item_detail);
								}
							}
						}
					}
					// $this->db->insert_batch('ta_rinc_penerimaan', $data);
					//delete file from server
					@unlink('././file/excel/' . $data_upload['file_name']);

					$result['message']          = 'Proses Import Success. Total Import ' . $count . ' Produk';
					$result['MsgUpload']    = '';
					$result['success']       = true;
				}
			} else {
				$result['message']          = 'File Excel Tidak Ditemukan';
				$result['MsgUpload']    = '';
				$result['success']       = false;
				echo json_encode($result);
				die;
			}
		}

		echo json_encode($result);
	}
}
