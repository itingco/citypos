<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_tbl_produk_ascend extends CI_Model
{




	function get_data()
	{
		$DB2 = $this->load->database('db_ingco', TRUE);
		$DB2->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price1 as Harga_HET , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB2->from('IC_Items A');
		$DB2->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID');
		$DB2->join('IC_ItemPriceList C', 'A.ItemID = C.ItemID');
		$DB2->join('IC_Brands D', 'A.BrandID = D.BrandID');
		$DB2->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB2->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB2->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB2->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB2->where('A.Disabled', 0);
		$DB2->where('A.CategoryID', 14);
		$DB2->where('C.PriceLevelID', 3);
		return $DB2->get()->result_array();
		return $DB2->get();
	}

	function get_data_smi()
	{
		$DB3 = $this->load->database('db_smi', TRUE);
		$DB3->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price as Harga_HET , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB3->from('IC_Items A');
		$DB3->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID', 'left');
		$DB3->join('IC_ItemPrices  C', 'A.ItemID = C.ItemID', 'left');
		$DB3->join('IC_Brands D', 'A.BrandID = D.BrandID', 'left');
		$DB3->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB3->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB3->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB3->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB3->where('A.Disabled', 0);
		$DB3->where('A.CategoryID', 1);
		$DB3->where('C.PriceLevelID', 1);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB3->get();
	}

	function get_data_smi_HED()
	{
		$DB3 = $this->load->database('db_smi', TRUE);
		$DB3->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price as Harga_HED , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB3->from('IC_Items A');
		$DB3->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID', 'left');
		$DB3->join('IC_ItemPrices  C', 'A.ItemID = C.ItemID', 'left');
		$DB3->join('IC_Brands D', 'A.BrandID = D.BrandID', 'left');
		$DB3->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB3->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB3->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB3->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB3->where('A.Disabled', 0);
		$DB3->where('A.CategoryID', 1);
		$DB3->where('C.PriceLevelID', 9);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB3->get();
	}

	function get_data_smi_HEN()
	{
		$DB3 = $this->load->database('db_smi', TRUE);
		$DB3->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price as Harga_HEN , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB3->from('IC_Items A');
		$DB3->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID', 'left');
		$DB3->join('IC_ItemPrices  C', 'A.ItemID = C.ItemID', 'left');
		$DB3->join('IC_Brands D', 'A.BrandID = D.BrandID', 'left');
		$DB3->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB3->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB3->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB3->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB3->where('A.Disabled', 0);
		$DB3->where('A.CategoryID', 1);
		$DB3->where('C.PriceLevelID', 8);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB3->get();
	}

	function get_data_smi_HEP()
	{
		$DB3 = $this->load->database('db_smi', TRUE);
		$DB3->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price as Harga_HEP , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB3->from('IC_Items A');
		$DB3->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID', 'left');
		$DB3->join('IC_ItemPrices  C', 'A.ItemID = C.ItemID', 'left');
		$DB3->join('IC_Brands D', 'A.BrandID = D.BrandID', 'left');
		$DB3->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB3->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB3->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB3->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB3->where('A.Disabled', 0);
		$DB3->where('A.CategoryID', 1);
		$DB3->where('C.PriceLevelID', 10);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB3->get();
	}

	function get_data_ingco()
	{
		$DB2 = $this->load->database('db_ingco', TRUE);
		$DB2->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, D.BrandName AS brands, C.Price1 as Harga_HET , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM , B.FamilyName as kategori, B.FamilyCode as kd_kategori, A.Specification as spesifikasi');
		$DB2->from('IC_Items A');
		$DB2->join('IC_StockFamily B', 'A.FamilyID = B.FamilyID');
		$DB2->join('IC_ItemPriceList C', 'A.ItemID = C.ItemID');
		$DB2->join('IC_Brands D', 'A.BrandID = D.BrandID', 'left');
		$DB2->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB2->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB2->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB2->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB2->where('A.Disabled', 0);
		$DB2->where('A.CategoryID', 14);
		$DB2->where('C.PriceLevelID', 3);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB2->get();
	}

	function get_data_promo()
	{
		$DB2 = $this->load->database('db_ingco', TRUE);
		$DB2->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, C.Price1 as Harga_HET , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM ');
		$DB2->from('IC_Items A');
		$DB2->join('IC_ItemPriceList C', 'A.ItemID = C.ItemID');
		$DB2->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB2->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB2->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB2->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB2->where('A.CategoryID', 15);
		$DB2->where('C.PriceLevelID', 3);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB2->get();
	}

	function get_data_promo_smi()
	{
		$DB2 = $this->load->database('db_smi', TRUE);
		$DB2->select('A.ItemID as id, A.ItemCode as kd_produk, A.ItemName AS nama_produk, C.Price1 as Harga_HET , E3.UOMCode as UOM3, E2.UOMCode as UOM2, E1.UOMCode as UOM1, E.UOMCode as UOM ');
		$DB2->from('IC_Items A');
		$DB2->join('IC_ItemPriceList C', 'A.ItemID = C.ItemID', 'left');
		$DB2->join('IC_UOM E', 'A.UOMID1 = E.UOMID', 'left');
		$DB2->join('IC_UOM E1', 'A.UOMID2 = E1.UOMID', 'left');
		$DB2->join('IC_UOM E2', 'A.UOMID3 = E2.UOMID', 'left');
		$DB2->join('IC_UOM E3', 'A.UOMID4 = E3.UOMID', 'left');
		$DB2->where('A.CategoryID', 7);
		// echo json_encode($DB2->get()->result());
		// die;
		$DB2->where('C.PriceLevelID', 1);
		// $DB2->where('A.ItemCode', 'AAC1408');
		// return $DB2->get()->result_array();
		return $DB2->get();
	}
}
