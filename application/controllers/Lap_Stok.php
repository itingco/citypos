<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Stok extends CI_Controller
{
    function __construct()
    {
		parent::__construct();
        $this->load->model('m_stock');
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Stok';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_lap_Stok.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();
		// $data['warehouse']       = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		if($id_gerai != ''){
			$data['warehouse']       = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();
		}else{
			$data['warehouse']       = $this->db->get('tb_warehouse')->result_array();
		}
        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_stok', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		$id_warehouse = $this->input->post('warehouse');
		if($id_gerai != ''){
			$id_gerai = $this->m_stock->getIdgerai($id_warehouse); 
		}else{
			$id_gerai = $id_gerai;
		}
        $this->load->library('crystalreport', array('file' => 'RptStok'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_End'));
        $this->crystalreport->SetParameterField(3, (string) $this->input->post('Kd_Kategori'));
		$this->crystalreport->SetParameterField(4, (string) $id_gerai);
		$this->crystalreport->SetParameterField(5, (string) $this->input->post('warehouse'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptStok.pdf', '31'); // "Nama File", "Format Report"
    }
}
