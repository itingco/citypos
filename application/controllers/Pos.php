<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pos extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_pos');
    }

    public function index()
    {
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_pos.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Pembayaran']     = $this->db->get('ref_pembayaran')->result_array();
        $data['Customer']       = $this->db->get('ta_customer')->result_array();
        $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();
        $data['Bank']           = $this->db->get('ref_bank')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_pos', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getDataStok()
    {
        $data = $this->m_pos->getProduk();
        echo json_encode($data);
    }

    public function getData()
    {
        $Status = $this->input->post('Status');
        $data = $this->m_pos->getData($Status);
        echo json_encode($data);
    }

    public function getDetail()
    {
        $Id     = $this->input->post('Id');
        $data   = $this->m_pos->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail()
    {
        $Id                 = $this->input->post('Id');
        $data['Produk']     = $this->m_pos->getEditDetail($Id);
        $data['Stok']       = $this->db->query('[dbo].[ApiStokId] ?', [$data['Produk'][0]['Kd_Produk']])->result_array();
        echo json_encode($data);
    }

    public function getEdit()
    {
        $Id = $this->input->post('Id');
        $data = $this->m_pos->getEdit($Id);
        echo json_encode($data);
    }

    public function getDataCetak()
    {
        $Id = $this->input->post('No_Transaksi');
        $data = $this->m_pos->getDataCetak($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('No_Transaksi', 'No_Transaksi', 'required');
        $this->form_validation->set_rules('Tgl_Transaksi', 'Tgl_Transaksi', 'required');
        $this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');
        $this->form_validation->set_rules('Kd_Pembayaran', 'Kd_Pembayaran', 'required');
        $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
                'Tgl_Transaksi' => htmlspecialchars($this->input->post('Tgl_Transaksi')),
                'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
                'Kd_Pembayaran' => htmlspecialchars($this->input->post('Kd_Pembayaran')),
                'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
                'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                'Status'        => 1,
                'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_pos->saveData($data);

            if ($query == true) {
                if ($this->input->post('Kd_Produk') !== null) {
                    $leng_arr = count($this->input->post('Kd_Produk'));
                    for ($i = 0; $i < $leng_arr; $i++) {

                        $Harga      = str_replace('.', '', $this->input->post('Harga')[$i]);
                        $Jumlah     = str_replace('.', '', $this->input->post('Jumlah')[$i]);

                        $data2   = [
                            'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
                            'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')[$i]),
                            'Qty'           => htmlspecialchars($this->input->post('Qty')[$i]),
                            'Satuan'        => htmlspecialchars($this->input->post('Satuan')[$i]),
                            'Harga'         => $Harga,
                            'Discount'      => htmlspecialchars($this->input->post('Discount')[$i]),
                            'Jumlah'        => $Jumlah,
                            'Ppn'           => 0,
                            'Tax_Service'   => 0,
                            'Catatan'       => htmlspecialchars($this->input->post('Catatan')[$i]),
                            'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                            'Tgl_Input'     => date('Y-m-d H:i:s')
                        ];


                        $query = $this->m_pos->saveDetail($data2);

                        if ($query != true) {
                            $result['Msg']       = $this->db->error()['message'];
                            $result['Status']    = false;
                            echo json_encode($result);
                            die;
                        }
                    }

                    if ($query == true) {
                        $result['Msg']       = 'Save Success';
                        $result['Status']    = true;
                    }
                } else {
                    $result['Msg']       = 'Save Success. No Item !!!';
                    $result['Status']    = true;
                    echo json_encode($result);
                    die;
                }
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
                echo json_encode($result);
                die;
            }
        }

        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editData()
    {
        $this->form_validation->set_rules('No_Transaksi', 'No_Transaksi', 'required');
        $this->form_validation->set_rules('Tgl_Transaksi', 'Tgl_Transaksi', 'required');
        $this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');
        $this->form_validation->set_rules('Kd_Pembayaran', 'Kd_Pembayaran', 'required');
        $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Tgl_Transaksi' => htmlspecialchars($this->input->post('Tgl_Transaksi')),
                'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
                'Kd_Pembayaran' => htmlspecialchars($this->input->post('Kd_Pembayaran')),
                'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
                'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];

            $query = $this->m_pos->editData($where, $data);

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

    public function cancelData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_pos->cancelData($key);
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

    public function deleteDetail()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_pos->deleteDetail($key);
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

    public function cekKode()
    {
        $Kode = $this->input->post('Kode');
        $Id = $this->input->post('Id');

        if ($Id != '') {
            $this->db->where('Id', $Id);
            $KodeAwal = $this->db->get('ta_pos')->row('No_Terima');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_pos->cekKode($Kode);
            }
        } else {
            $query = $this->m_pos->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode pos Sudah Digunakan';
            $result['Status']   = true;
        } else {
            $result['Msg']      = '';
            $result['Status']   = false;
        }

        echo json_encode($result);
    }

    // Simpan Detail
    public function saveDetail()
    {
        if ($this->input->post('Kd_Produk') !== null) {
            $leng_arr = count($this->input->post('Kd_Produk'));
            for ($i = 0; $i < $leng_arr; $i++) {

                $Harga      = str_replace('.', '', $this->input->post('Harga')[$i]);
                $Jumlah     = str_replace('.', '', $this->input->post('Jumlah')[$i]);

                $data2   = [
                    'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
                    'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')[$i]),
                    'Qty'           => htmlspecialchars($this->input->post('Qty')[$i]),
                    'Satuan'        => htmlspecialchars($this->input->post('Satuan')[$i]),
                    'Harga'         => $Harga,
                    'Discount'      => htmlspecialchars($this->input->post('Discount')[$i]),
                    'Jumlah'        => $Jumlah,
                    'Catatan'       => htmlspecialchars($this->input->post('Catatan')[$i]),
                    'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                    'Tgl_Input'     => date('Y-m-d H:i:s')
                ];


                $query = $this->m_pos->saveDetail($data2);

                if ($query != true) {
                    $result['Msg']       = $this->db->error()['message'];
                    $result['Status']    = false;
                    echo json_encode($result);
                    die;
                }
            }

            if ($query == true) {
                $result['Msg']       = 'Save Success';
                $result['Status']    = true;
            }
        } else {
            $result['Msg']       = 'No Item';
            $result['Status']    = false;
        }
        echo json_encode($result);
    }

    // Simpan Perubahan Data
    public function editDetail()
    {

        $this->form_validation->set_rules('Id_2', 'Id_2', 'required');
        $this->form_validation->set_rules('Kd_Produk', 'Kd_Produk', 'required');
        $this->form_validation->set_rules('Qty', 'Qty', 'required');
        $this->form_validation->set_rules('Satuan', 'Satuan', 'required');
        $this->form_validation->set_rules('Jumlah', 'Jumlah', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Jumlah     = str_replace('.', '', $this->input->post('Jumlah'));
            $Tax        = str_replace('.', '', $this->input->post('Tax_Service'));
            $Ppn        = str_replace('.', '', $this->input->post('Ppn'));

            $data   = [
                'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')),
                'Qty'           => htmlspecialchars($this->input->post('Qty')),
                'Satuan'        => htmlspecialchars($this->input->post('Satuan')),
                'Harga'         => htmlspecialchars($this->input->post('Harga')),
                'Discount'      => htmlspecialchars($this->input->post('Discount')),
                'Ppn'           => $Ppn,
                'Tax_Service'   => $Tax,
                'Jumlah'        => $Jumlah,
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_pos->editDetail($where, $data);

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

    public function getDataBarcode()
    {
        $Kode   = $this->input->post('Kode');

        $this->db->select('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan, SUM(B.Qty) AS Stock_Penerimaan');
        $this->db->from('ta_produk A');
        $this->db->join('ta_rinc_penerimaan B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('Barcode', $Kode);
        $this->db->group_by('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Satuan');
        $query  = $this->db->get()->result_array();

        if (count($query) > 0) {
            $result['Msg']      = '';
            $result['Status']   = true;
            $result['Data']     = $query;
        } else {
            $result['Msg']      = 'Data Tidak Ditemukan';
            $result['Status']   = false;
            $result['Data']     = '';
        }

        echo json_encode($result);
    }

    public function struk1()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $this->load->library('crystalreport', array('file' => 'Struk50mm'));

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));

        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);

        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk50mm.pdf', '31'); // "Nama File", "Format Report"
    }

    public function struk2()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $this->load->library('crystalreport', array('file' => 'Struk80mm'));

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));

        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);

        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk80mm.pdf', '31');
    }

    public function struk3()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');
        $this->load->library('crystalreport', array('file' => 'Invoice'));

        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);

        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk80mm.pdf', '31');
    }
}
