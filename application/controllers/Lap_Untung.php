<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Untung extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $dataheader['judul']    = 'Laporan Untung';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = ''; // s_lap_perbandingan.js
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));
		$data['id_gerai']  = $this->session->userdata['logged_in']['id_gerai'];
		$data['gerai']       = $this->db->get('tb_gerai')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_untung', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
		if($id_gerai != ''){
			$id_gerai = $id_gerai;
		}else{
			$id_gerai = $this->input->post('gerai');
		}

        $this->load->library('crystalreport', array('file' => 'RptKeuntungan'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_End'));
		$this->crystalreport->SetParameterField(3, (string) $this->session->userdata['logged_in']['id_gerai']);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptStok.pdf', '31'); // "Nama File", "Format Report"
    }
}
