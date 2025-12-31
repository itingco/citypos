<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_KartuStok extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Kartu Stok';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = ''; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Kategori']       = $this->db->get('ta_produk')->result_array();
		$data['warehouse']       = $this->db->where('id_gerai', $this->session->userdata['logged_in']['id_gerai'])->get('tb_warehouse')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_Kartustok', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptKartuStok'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Kd_Produk'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(3, (string) $this->input->post('Tgl_End'));
		$this->crystalreport->SetParameterField(4, (string) $this->session->userdata['logged_in']['id_gerai']);
		$this->crystalreport->SetParameterField(5, (string) $this->input->post('warehouse'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptStok.pdf', '31'); // "Nama File", "Format Report"
    }
}
