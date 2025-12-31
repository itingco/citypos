<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mobile_Lap extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
		$this->load->model('m_pos');
    }

    public function LapPenerimaan()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $No_Penerimaan = $this->input->get('No_Penerimaan');
        $Id_Toko = $this->input->get('Id_Toko');

        $this->load->library('crystalreport', array('file' => 'RptPenerimaan'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string)$No_Penerimaan);
		$this->crystalreport->SetParameterField(2, (string)$Id_Toko);
        $this->crystalreport->CollectReport($Id_Toko);

        $this->crystalreport->generateReport('RptPenerimaan.pdf', '31', $Id_Toko); // "Nama File", "Format Report", "Id User"
    }

    public function LapStok()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Tgl_Start = $this->input->get('Tgl_Start');
        $Tgl_End = $this->input->get('Tgl_End');
        $Kategori = $this->input->get('Kategori');
        $Id_User = $this->input->get('Id_User');
        $Id_Toko = $this->input->get('Id_Toko');
		$warehouse =  $this->m_pos->getIDwarehouse($Id_Toko);

        $this->load->library('crystalreport', array('file' => 'RptStok'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $Tgl_Start);
        $this->crystalreport->SetParameterField(2, (string) $Tgl_End);
        $this->crystalreport->SetParameterField(3, (string) $Kategori);
        $this->crystalreport->SetParameterField(4, (string) $Id_Toko);
		$this->crystalreport->SetParameterField(5, (string) $warehouse);
        $this->crystalreport->CollectReport($Id_User);

        $this->crystalreport->generateReport('RptStok', '31', $Id_User); // "Nama File", "Format Report", "Id User"
    }

    public function LapKartuStok()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Tgl_Start = $this->input->get('Tgl_Start');
        $Tgl_End = $this->input->get('Tgl_End');
        $Kd_Produk = $this->input->get('Kd_Produk');
        $Id_User = $this->input->get('Id_User');
        $Id_Toko = $this->input->get('Id_Toko');

        $this->load->library('crystalreport', array('file' => 'RptKartuStok'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $Kd_Produk);
        $this->crystalreport->SetParameterField(2, (string) $Tgl_Start);
        $this->crystalreport->SetParameterField(3, (string) $Tgl_End);
        $this->crystalreport->SetParameterField(4, (string) $Id_Toko);
        $this->crystalreport->CollectReport($Id_User);

        $this->crystalreport->generateReport('RptKartuStok', '31', $Id_User); // "Nama File", "Format Report", "Id User"
    }

    public function LapTransaksi()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Tgl_Start = $this->input->get('Tgl_Start');
        $Tgl_End = $this->input->get('Tgl_End');
        $Jenis = $this->input->get('Jenis');
        $Status = $this->input->get('Status');
        $Id_User = $this->input->get('Id_User');
        $Id_Toko = $this->input->get('Id_Toko');

        $this->load->library('crystalreport', array('file' => $Jenis));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $Tgl_Start);
        $this->crystalreport->SetParameterField(2, (string) $Tgl_End);
        $this->crystalreport->SetParameterField(3, (string) $Status);
        $this->crystalreport->SetParameterField(4, (string) $Id_Toko);
        $this->crystalreport->CollectReport($Id_User);

        $this->crystalreport->generateReport('RptTransaksi', '31', $Id_User); // "Nama File", "Format Report", "Id User"
    }
}
