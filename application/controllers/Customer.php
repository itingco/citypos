<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Customer extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_customer');
    }

    public function index()
    {
        $dataheader['judul']    = 'Master Customer';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_customer.js?v=1.0.2'; // 
        $dataheader['Data']     = addMenu();

        $data['Tipe']           = $this->db->get('ref_tipe')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_customer', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    // public function getData()
    // {
    //     $data = $this->m_customer->getData();
    //     echo json_encode($data);
    // }

	public function getData()
	{
		// $data = $this->m_customer->getData();
		// $data = $this->m_customer->getDataByJenisCustomer('reguler');
		$data = $this->m_customer->getAllCustomer();
		echo json_encode($data);
	}

    public function getEdit($Id)
    {
        $data = $this->m_customer->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Nama', 'Nama', 'required');
        $this->form_validation->set_rules('No_Telp', 'No_Telp', 'required');
        $this->form_validation->set_rules('Alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('Jk', 'Jk', 'required');
        $this->form_validation->set_rules('Tgl_Bergabung', 'Tgl_Bergabung', 'required');
        $this->form_validation->set_rules('Status', 'Status', 'required');
        $this->form_validation->set_rules('Id_Tipe', 'Id_Tipe', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $plafon = str_replace('.', '', $this->input->post('Nilai_Plafond'));

            $data   = [
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'No_Telp'       => htmlspecialchars($this->input->post('No_Telp')),
                'Pekerjaan'     => htmlspecialchars($this->input->post('Pekerjaan')),
                'Alamat'        => htmlspecialchars($this->input->post('Alamat')),
                'Jk'            => htmlspecialchars($this->input->post('Jk')),
                'Tgl_Bergabung' => htmlspecialchars($this->input->post('Tgl_Bergabung')) . ' ' . date('H:i:s'),
                'Status'        => htmlspecialchars($this->input->post('Status')),
                'Kota'          => htmlspecialchars($this->input->post('Kota')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'Id_Tipe'       => htmlspecialchars($this->input->post('Id_Tipe')),
                'Nilai_Plafond' => $plafon,
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_customer->saveData($data);

            if ($query == true) {
                $result['Msg']       = 'Save Success';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editData()
    {

        $plafon = str_replace('.', '', $this->input->post('Nilai_Plafond'));

        $data   = [
            'Nama'          => htmlspecialchars($this->input->post('Nama')),
            'No_Telp'       => htmlspecialchars($this->input->post('No_Telp')),
            'Pekerjaan'     => htmlspecialchars($this->input->post('Pekerjaan')),
            'Alamat'        => htmlspecialchars($this->input->post('Alamat')),
            'Jk'            => htmlspecialchars($this->input->post('Jk')),
            'Tgl_Bergabung' => htmlspecialchars($this->input->post('Tgl_Bergabung')) . ' ' . date('H:i:s'),
            'Status'        => htmlspecialchars($this->input->post('Status')),
            'Kota'          => htmlspecialchars($this->input->post('Kota')),
            'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
            'Id_Tipe'       => htmlspecialchars($this->input->post('Id_Tipe')),
            'Nilai_Plafond' => $plafon,
            'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
            'Tgl_Update'    => date('Y-m-d H:i:s')
        ];

        $where = ['Id' => $this->input->post('Id')];

        $query = $this->m_customer->editData($where, $data);

        if ($query == true) {
            $result['Msg']       = 'Save Success';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($result);
    }

    public function getBarcode($Id)
    {
        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
        echo $generator->getBarcode($Id, $generator::TYPE_CODE_128);
    }

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_customer->deleteId($key);
        }

        if ($query == true) {
            $result['Msg']      = 'Data Berhasil Di Hapus . . .';
            $result['Status']   = true;
        } else {
            $result['Msg']      = $this->db->error()['message'];
            $result['Status']   = false;
        }

        echo json_encode($result);
    }

	public function getTransaksi($customer_id){
		$transaksi= $this->m_customer->getTransaksiByCustomer($customer_id);
		echo json_encode($transaksi);
	}

	public function transaction($id)
	{
        $dataheader['judul']    = 'Customer Transaction';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_transaksi_customer.js'; // 
        $dataheader['Data']     = addMenu();

        $data['Tipe']           = $this->db->get('ref_tipe')->result_array();
        $data['Menu']           = isAksi($this->uri->segment(1));
		$data['customer_id']	= $id;
		
        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_transaksi_customer', $data);
        $this->load->view('templates/footer', $datafooter);
	}
}
