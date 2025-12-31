<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Stok_Sp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Stok Sparepart';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = ''; // s_lap_Stok_sp.js
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Kategori']       = $this->db->get('ref_kategori_produk')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_stok_sp', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptStok_Sp'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_End'));
        $this->crystalreport->SetParameterField(3, (string) $this->input->post('Kd_Kategori'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptStok.pdf', '31'); // "Nama File", "Format Report"
    }
}
