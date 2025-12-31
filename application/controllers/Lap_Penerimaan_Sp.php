<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Penerimaan_Sp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Penerimaan Sparepart';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_lap_penerimaan_sp.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Penerimaan']     = $this->db->get('ta_penerimaan_sp')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_penerimaan_sp', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptPenerimaan_Sp'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Terima'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptPenerimaan.pdf', '31'); // "Nama File", "Format Report"
    }
}
