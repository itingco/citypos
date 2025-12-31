<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Hutang_Ap extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Stok';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = ''; // s_Lap_Hutang_Ap.js
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        // $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_hutang_ap', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptHutangAP'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        // $this->crystalreport->SetParameterField(1, (string) $this->input->post('Status'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptHutangAP.pdf', '31'); // "Nama File", "Format Report"
    }
}
