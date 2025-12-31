<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lap_Penerimaan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
		$this->load->model('m_penerimaan');
    }

    public function index()
    {
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];
        $dataheader['judul']    = 'Laporan Penerimaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_lap_penerimaan.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        // $data['Penerimaan']     = $this->db->get_where('ta_penerimaan', array('id_gerai' => $id_gerai))->result_array();
		// $data['Penerimaan']      = $this->m_penerimaan->getDataPenerimaan($id_gerai);
		if($id_gerai != ''){
			$data['Penerimaan']      = $this->m_penerimaan->getDataPenerimaan($id_gerai);
		}else{
			$data['Penerimaan']      = $this->m_penerimaan->getPenerimaan();
		}
        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_lap_penerimaan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function laporan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'RptPenerimaan'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Terima'));
		$this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['id_gerai']);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('RptPenerimaan.pdf', '31'); // "Nama File", "Format Report"
    }
}
