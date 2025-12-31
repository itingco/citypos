<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Terima_Service extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_terima_service');
    }

    public function index()
    {
        $dataheader['judul']    = 'Terima Service';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_terima_service.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Satuan']         = $this->db->get('ref_satuan')->result_array();
        $data['Produk']         = $this->db->get('ta_produk')->result_array();
        $data['Costumer']       = $this->db->get('ta_customer')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_terima_service', $data);
        $this->load->view('templates/footer', $datafooter);
    }
}
