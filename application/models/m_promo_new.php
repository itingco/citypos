<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_promo_new extends CI_Model
{
	public function storePromo($data)
	{
		$query = $this->db->insert('tbl_promo', $data);
		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	public function updatePromo($data, $condition)
	{
		return $this->db->update('tbl_promo', $data, $condition);
	}

	public function getPromo($condition)
	{
		return $this->db->get_where('tbl_promo', $condition)->row();
	}

	public function getPromos($condition)
	{
		$this->db->join('ap_user b', 'a.created_by =  b.Id_User', 'inner');
		$this->db->order_by('a.created_at', 'desc');
		return $this->db->get_where('tbl_promo a', $condition)->result_object();
	}

	public  function storePromoItem($data)
	{
		$query = $this->db->insert('tbl_promo_item', $data);
		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	public function updataPromoItem($data, $condition)
	{
		return $this->db->update('tbl_promo_item', $data, $condition);
	}

	// public function deletePromoItem($condition)
	// {
	// 	return $this->db->delete('tbl_promo_item', $condition);
	// }

	public function getPromoItem($condition)
	{
		return $this->db->get_where('tbl_promo_item', $condition)->row();
	}

	public function getPromoItems($condition)
	{
		return $this->db->get_where('tbl_promo_item', $condition)->result_object();
	}

	public function storePromoItemDetail($data)
	{
		$query = $this->db->insert('tbl_promo_item_detail', $data);
		if (!$query) {
			return false;
		} else {
			return true;
		}
	}

	public function updatePromoItemDetail($data, $condition)
	{
		return $this->db->update('tbl_promo_item_detail', $data, $condition);
	}

	public function getPromoItemDetail($condition = null)
	{
		if ($condition === null) {
			return $this->db->get('tbl_promo_item_detail')->result_array();
		} else {
			return $this->db->get_where('tbl_promo_item_detail', $condition)->result_array();
		}
	}

	public function getDiskonPromo($itemCode, $qty = 1)
	{
		$this->db->join('tbl_promo b', 'b.id = a.promo_id', 'inner');
		$this->db->select('a.*, b.keterangan');
		$today = date('Y-m-d');
		// $today = '2022-09-01';
		// $promo_item = $this->db->get_where('tbl_promo_item a', [
		// 	'a.item_code' 		=> $itemCode,
		// 	'b.deleted_at' 		=> null,
		// 	'b.deleted_by'		=> null,
		// 	'b.isActive'		=> 1,
		// 	'b.periode_from <='	=> $today,
		// 	'b.periode_to >='	=> $today,
		// 	'a.deleted_at' 		=> null,
		// 	'a.deleted_by'		=> null,
		// ])->result_object();

		$promo_item = $this->db->from('tbl_promo_item a')
			->where('a.item_code', $itemCode)
			->where('a.deleted_at',  null)
			->where('b.deleted_by', null)
			->where('b.isActive', 1)
			->where('b.periode_from <=', $today)
			->group_start()
			->where('b.periode_to >=', $today)
			->or_where('b.periode_to', '1900-01-01 00:00:00')
			->group_end()
			->where('a.deleted_at', null)
			->where('a.deleted_by', null)
			->get()
			->result_object();
			
		$diskons = array();
		$getItem = array();
		foreach ($promo_item as $key => $el) {
			if ($key < count($promo_item) - 1) {
				if ($el->min_qty <= $qty && $promo_item[$key + 1]->min_qty > $qty) {
					$detail = $this->getPromoItemDetail(['promo_item_id' => $el->id, 'deleted_at' => null, 'deleted_by' => null]);
					if ($el->jenis_diskon === 'persen') {
						array_push($diskons, $detail[0]['discount_percentage']);
					} else {
						foreach ($detail as $key => $ek) {
							$temp = new stdClass();
							$temp->item_code = $ek['item_code'];
							$temp->qty = $ek['qty'];
							$temp->item_name = $ek['item_name'];
							array_push($getItem, $temp);
						}
					}
				}
			} else {
				if ($el->min_qty <= $qty) {
					$detail = $this->getPromoItemDetail(['promo_item_id' => $el->id, 'deleted_at' => null, 'deleted_by' => null]);
					if ($el->jenis_diskon === 'persen') {
						if ($el->jenis_diskon === 'persen') {
							array_push($diskons, $detail[0]['discount_percentage']);
						}
					} else {
						foreach ($detail as $key => $ek) {
							$temp = new stdClass();
							$temp->item_code = $ek['item_code'];
							$temp->qty = $ek['qty'];
							$temp->item_name = $ek['item_name'];
							array_push($getItem, $temp);
						}
					}
				}
			}
		}
		$result = new stdClass();
		$result->diskons = $diskons;
		$result->get_items = $getItem;
		// echo json_encode([$result, $qty]);
		return $result;
	}

	// public function deletePromoItem($condition)
	// {
	// 	return $this->db->delete('tbl_promo_item', $condition);
	// }

	// public function deletePromoItemDetail($condition)
	// {
	// 	return $this->db->delete('tbl_promo_item_detail', $condition);
	// }
}
