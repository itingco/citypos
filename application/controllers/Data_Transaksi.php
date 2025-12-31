<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_Transaksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_data_transaksi');
    }

    public function index()
    {
        $dataheader['judul']    = 'Data Transaksi';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_data_transaksi.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_data_transaksi', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $Dari = $this->input->post('Dari');
        $Sampai = $this->input->post('Sampai');
        $Status = $this->input->post('Status');
		$id_gerai = $this->session->userdata['logged_in']['id_gerai'];

        // $data = $this->m_data_transaksi->getData($Dari, $Sampai, $Status);
        $sp = "[dbo].[ExportHarian] ?, ?, ?, ?";
        $params = array(
            'Tgl_Start' => $Dari,
            'Tgl_End' => $Sampai,
            'Status' => $Status,
			'id_gerai' => $id_gerai
        );
        $data = $this->db->query($sp, $params)->result();

        echo json_encode($data);
    }

    public function getDetail()
    {

        $No_Transaksi = $this->input->post('No_Transaksi');

        $data = $this->m_data_transaksi->getDataDetail($No_Transaksi);
        echo json_encode($data);
    }

    public function ExportExcel()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $this->load->library('crystalreport', array('file' => 'ExportHarian'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('Tgl_Start'));
        $this->crystalreport->SetParameterField(2, (string) $this->input->post('Tgl_End'));
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReportDownload('29'); // "Nama File", "Format Report"
    }
}
