<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_order');
    }

    public function index()
    {
        $dataheader['judul']    = 'Sales Order (SO)';
        $dataheader['css']      = 'css_order.css'; // 
        $datafooter['js']       = 's_order.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Pembayaran']     = $this->db->get('ref_pembayaran')->result_array();
        $data['Customer']       = $this->db->get('ta_customer')->result_array();
        // $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();
        $data['Bank']           = $this->db->get('ref_bank')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_order', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getDataStok()
    {
        $key = $this->input->post('key');

        $data = $this->m_order->getProduk($key);
        echo json_encode($data);
    }

    public function getData()
    {
        $Status = $this->input->post('Status');
        $data = $this->m_order->getData($Status);
        echo json_encode($data);
    }

    public function getDataCetak()
    {
        $Id = $this->input->post('No_Transaksi');
        $data = $this->m_order->getDataCetak($Id);
        echo json_encode($data);
    }

    // Generate No Order
    public function getNoOrder()
    {
        $Perusahaan  = $this->db->get('ref_perusahaan')->result_array();
        $Tahun    = date('Y');
        $Bulan    = date('m');

        $this->db->where('YEAR(Tgl_Order)', $Tahun);
        $this->db->where('MONTH(Tgl_Order)', $Bulan);
        $all_Order = $this->db->get('ta_order')->num_rows();
        $Order = str_pad(($all_Order + 1), 4, '0', STR_PAD_LEFT);
        $Kd_Perusahaan = str_pad(($Perusahaan[0]['Id']), 2, '0', STR_PAD_LEFT);

        $Order_Ke = 'SO/' . $Kd_Perusahaan . '/' . date('y') . date('m') . $Order;
        echo json_encode($Order_Ke);
    }

    public function CekNoTransaksi()
    {
        $key = $this->input->post('key');

        $this->db->select('A.No_Transaksi, SUM(B.Jumlah) AS Jumlah');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_rinc_transaksi B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
        $this->db->like('A.No_Transaksi', $key);
        $this->db->limit('7', '0');
        $this->db->order_by('A.No_Transaksi', 'DESC');
        $this->db->group_by('A.No_Transaksi');
        $Data = $this->db->get()->result_array();

        echo json_encode($Data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('No_Order', 'No_Order', 'required');
        $this->form_validation->set_rules('Tgl_Order', 'Tgl_Order', 'required');
        $this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Order'      => htmlspecialchars($this->input->post('No_Order')),
                'Tgl_Order'     => htmlspecialchars($this->input->post('Tgl_Order')),
                'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
                'Order_Time'    => date('H:i:s'),
                'Status'        => 1,
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_order->saveData($data);

            if ($query == true) {
                if ($this->input->post('Kd_Produk') !== null) {
                    $leng_arr = count($this->input->post('Kd_Produk'));
                    for ($i = 0; $i < $leng_arr; $i++) {
                        $data2   = [
                            'No_Order'      => htmlspecialchars($this->input->post('No_Order')),
                            'Kategori'      => 1,
                            'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')[$i]),
                            'Nama_Produk'   => htmlspecialchars($this->input->post('Nama_Produk')[$i]),
                            'Qty'           => htmlspecialchars($this->input->post('Qty')[$i]),
                            'Catatan'       => htmlspecialchars($this->input->post('Catatan')[$i]),
                            'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                            'Tgl_Input'     => date('Y-m-d H:i:s')
                        ];

                        $query = $this->m_order->saveDetail($data2);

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
                    $result['Msg']       = 'Save Success. No Item Add !!!';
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

    public function cancelData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_order->cancelData($key);
        }

        if ($query == true) {
            $result['Msg']      = 'Sales Order Berhasil Di Batalkan . . .';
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

        $query = $this->m_order->cekKode($Kode);

        if ($query > 0) {
            $result['Msg']      = 'No Sales Order Sudah Digunakan';
            $result['Status']   = true;
        } else {
            $result['Msg']      = '';
            $result['Status']   = false;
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

    public function printorder()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));
        $data = [
            'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
            'Nominal_Bayar' => $Bayar,
            'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
            'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
            'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref')
        ];
        $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
        $query = $this->m_order->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'Struk50mm'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk50mm.pdf', '31'); // "Nama File", "Format Report"
    }
}
