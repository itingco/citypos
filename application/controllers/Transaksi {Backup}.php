<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_pos');
    }

    public function index()
    {
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = 'css_transaksi.css'; // 
        $datafooter['js']       = 's_transaksi.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Pembayaran']     = $this->db->where('Kd_Pembayaran !=', 4)->get('ref_pembayaran')->result_array();
        $data['Customer']       = $this->db->get('ta_customer')->result_array();
        $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();
        $data['Bank']           = $this->db->get('ref_bank')->result_array();
        $data['PromoItem']      = $this->m_pos->getPromoItem();
        $data['Order']          = $this->m_pos->getOrder();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_transaksi', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getDataStok()
    {
        $key = $this->input->post('key');

        $data = $this->m_pos->getProduk($key);
        echo json_encode($data);
    }

    public function getDataBonus()
    {
        $Harga = $this->input->post('Harga');

        $data = $this->m_pos->getPromoData($Harga);
        echo json_encode($data);
    }

    public function getData()
    {
        $Status = $this->input->post('Status');
        $data = $this->m_pos->getData($Status);
        echo json_encode($data);
    }

    public function getRincOrder()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_pos->getRincOrder($No);
        echo json_encode($data);
    }

    public function getDataCetak()
    {
        $Id = $this->input->post('No_Transaksi');
        $data = $this->m_pos->getDataCetak($Id);
        echo json_encode($data);
    }

    public function cancelTransaksi()
    {
        $this->db->select('A.No_Retur, A.Source, B.No_Ref, B.Kd_Produk, B.Qty, B.Keterangan, A.Tgl_Retur');
        $this->db->from('ta_retur A');
        $this->db->join('ta_rinc_retur B', 'A.No_Retur = B.No_Retur', 'LEFT');
        $this->db->where('A.Source', '2');
        $this->db->where('B.No_Ref', $this->input->post('cariTrans'));
        $cekRetur = $this->db->get()->num_rows();

        if ($cekRetur > 0) {
            $result['Msg']       = 'Transaksi Sudah Memiliki Surat Retur.';
            $result['Status']    = false;
        } else {
            $data   = [
                'Status'        => 2,
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['No_Transaksi' => $this->input->post('cariTrans')];

            $query = $this->m_pos->editData($where, $data);

            if ($query == 0) {
                $result['Msg']       = 'Nomor Transaksi Tidak Ditemukan.';
                $result['Status']    = false;
            } else if ($query > 0) {
                $result['Msg']       = 'Cancel Transaction Successful';
                $result['Status']    = true;
            } else {
                $result['Msg']       = $this->db->error()['message'];
                $result['Status']    = false;
            }
        }

        echo json_encode($result);
    }

    public function getNoTransaksi()
    {
        $Perusahaan  = $this->db->get('ref_perusahaan')->result_array();
        $Tahun    = date('Y');
        $Bulan    = date('m');

        $this->db->where('YEAR(Tgl_Transaksi)', $Tahun);
        $this->db->where('MONTH(Tgl_Transaksi)', $Bulan);
        $all_transaction = $this->db->get('ta_transaksi')->num_rows();
        $all_transaction_sp = $this->db->get('ta_transaksi_sp')->num_rows();
        $transaction = str_pad(($all_transaction + $all_transaction_sp + 1), 4, '0', STR_PAD_LEFT);
        $Kd_Perusahaan = str_pad(($Perusahaan[0]['Id']), 2, '0', STR_PAD_LEFT);

        $Transaksi_Ke = $Kd_Perusahaan . '-' . date('y') . date('m') . $transaction;
        echo json_encode($Transaksi_Ke);
    }

    public function getDataTransaksi()
    {
        $this->db->select('A.No_Transaksi, A.Tgl_Transaksi, B.Nama AS Nama_Costumer, C.Nama_Karyawan, D.Nama_Pembayaran');
        $this->db->from('ta_transaksi A');
        $this->db->join('ta_customer B', 'A.Id_Customer = B.Id', 'LEFT');
        $this->db->join('ta_karyawan C', 'A.Id_Karyawan = C.Id_Karyawan', 'LEFT');
        $this->db->join('ref_pembayaran D', 'A.Kd_Pembayaran = D.Kd_Pembayaran', 'LEFT');
        $this->db->where('A.Status', 1);
        $data = $this->db->get()->result_array();

        echo json_encode($data);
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
        $this->form_validation->set_rules('No_Transaksi', 'No_Transaksi', 'required');
        $this->form_validation->set_rules('Tgl_Transaksi', 'Tgl_Transaksi', 'required');
        $this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');
        $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
                'Tgl_Transaksi' => htmlspecialchars($this->input->post('Tgl_Transaksi')),
                'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
                'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
                'No_Order'      => htmlspecialchars($this->input->post('Sales_Order')),
                'Status'        => 1,
                'Nominal_Voc'   => 0,
                'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_pos->saveData($data);

            if ($query == true) {
                if ($this->input->post('Kd_Produk') !== null) {
                    $leng_arr = count($this->input->post('Kd_Produk'));
                    $Total_Belanja = 0;

                    for ($i = 0; $i < $leng_arr; $i++) {

                        // Promo Khusus
                        $pk = $this->m_pos->getPromoKhusus($this->input->post('Kd_Produk')[$i]);
                        $Min_Belanja    = isset($pk[0]['Min_Belanja']) ? round($pk[0]['Min_Belanja']) : null;
                        $PromoKhusus    = isset($pk[0]['Diskon']) ? $pk[0]['Diskon'] : null;

                        $Harga      = str_replace('.', '', $this->input->post('Harga')[$i]);
                        // $Jumlah     = str_replace('.', '', $this->input->post('Jumlah')[$i]);
                        $Jumlah     = $Harga * $this->input->post('Qty')[$i];
                        $Diskon     = ($Jumlah * $this->input->post('Discount')[$i]) / 100;
                        $Jum_Keseluruhan = $Jumlah - $Diskon;
                        $Total_Belanja += $Jum_Keseluruhan;

                        $data2   = [
                            'No_Transaksi'  => htmlspecialchars($this->input->post('No_Transaksi')),
                            'Kd_Produk'     => htmlspecialchars($this->input->post('Kd_Produk')[$i]),
                            'Qty'           => htmlspecialchars($this->input->post('Qty')[$i]),
                            'Kategori'      => htmlspecialchars($this->input->post('Kategori')[$i]),
                            'Satuan'        => htmlspecialchars($this->input->post('Satuan')[$i]),
                            'Harga'         => $Harga,
                            'Discount'      => htmlspecialchars($this->input->post('Discount')[$i]),
                            'Jumlah'        => $Jum_Keseluruhan,
                            'Min_Belanja'   => $Min_Belanja,
                            'Diskon_Pk'     => $PromoKhusus,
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

                        $this->db->where('Id', 1);
                        $setting = $this->db->get('ta_setting')->result_array();

                        $Poin = $Total_Belanja / $setting[0]['Nilai'];

                        $data3 = ['Poin' => floor($Poin)];
                        $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];

                        $que = $this->m_pos->editData($where, $data3);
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
    // public function editData()
    // {
    //     $this->form_validation->set_rules('No_Transaksi', 'No_Transaksi', 'required');
    //     $this->form_validation->set_rules('Tgl_Transaksi', 'Tgl_Transaksi', 'required');
    //     $this->form_validation->set_rules('Id_Customer', 'Id_Customer', 'required');
    //     $this->form_validation->set_rules('Kd_Pembayaran', 'Kd_Pembayaran', 'required');
    //     $this->form_validation->set_rules('Id_Karyawan', 'Id_Karyawan', 'required');

    //     if ($this->form_validation->run() == false) {
    //         $result['Msg']       = 'Lengkapi Data';
    //         $result['Status']    = false;
    //     } else {
    //         $data   = [
    //             'Tgl_Transaksi' => htmlspecialchars($this->input->post('Tgl_Transaksi')),
    //             'Id_Customer'   => htmlspecialchars($this->input->post('Id_Customer')),
    //             'Kd_Pembayaran' => htmlspecialchars($this->input->post('Kd_Pembayaran')),
    //             'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
    //             'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
    //             'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
    //             'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
    //             'Tgl_Update'    => date('Y-m-d H:i:s')
    //         ];

    //         $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];

    //         $query = $this->m_pos->editData($where, $data);

    //         if ($query == true) {
    //             $result['Msg']       = 'Save Success';
    //             $result['Status']    = true;
    //         } else {
    //             $result['Msg']       = $this->db->error()['message'];
    //             $result['Status']    = false;
    //         }
    //     }

    //     echo json_encode($result);
    // }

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

    public function CekPromo()
    {
        $Kd_Produk = $this->input->post('Kd_Produk');

        $Produk = $this->db->where('Kd_Produk', $Kd_Produk)->get('Ta_Produk')->result();

        $sp = "[dbo].[Sp_CekPromo] ?, ?, ?";
        $params = array(
            'Kd_Produk' => $Produk[0]->Kd_Produk,
            'Kd_Kategori' => $Produk[0]->Kd_Kategori,
            'Merek' => $Produk[0]->Merek
        );
        $CekPromo = $this->db->query($sp, $params)->result_array();

        echo json_encode($CekPromo);
    }

    public function getDataBarcode()
    {
        $Kode   = $this->input->post('Kode');

        $this->db->select('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Harga_1, A.Harga_2, A.Harga_3, A.Diskon, A.Kd_Kategori, A.Satuan, SUM(B.Qty) AS Stock_Penerimaan');
        $this->db->from('ta_produk A');
        $this->db->join('ta_rinc_penerimaan B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('Barcode', $Kode);
        $this->db->group_by('A.Kd_Produk, A.Barcode, A.Nama, A.Harga, A.Harga_1, A.Harga_2, A.Harga_3, A.Diskon, A.Satuan, A.Kd_Kategori');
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

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));
        $Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
        $data = [
            'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
            'Nominal_Bayar' => $Bayar,
            'Nominal_Voc'   => $Voucher,
            'Ket_Voc'       => $this->input->post('Ket_Voc'),
            'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
            'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
            'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref')
        ];
        $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
        $query = $this->m_pos->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'StrukType_1_76mm'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk.pdf', '31'); // "Nama File", "Format Report"
    }

    public function struk2()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));
        $Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
        $data = [
            'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
            'Nominal_Bayar' => $Bayar,
            'Nominal_Voc'   => $Voucher,
            'Ket_Voc'       => $this->input->post('Ket_Voc'),
            'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
            'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
            'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref')
        ];
        $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
        $query = $this->m_pos->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'StrukType_2_76mm'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk.pdf', '31');
    }

    public function struk3()
    {
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        $Bayar = str_replace('.', '', $this->input->post('Bayar'));
        $Voucher = str_replace('.', '', $this->input->post('Nominal_Voc'));
        $data = [
            'Kd_Pembayaran' => $this->input->post('Kd_Pembayaran'),
            'Nominal_Bayar' => $Bayar,
            'Nominal_Voc'   => $Voucher,
            'Ket_Voc'       => $this->input->post('Ket_Voc'),
            'Tgl_JthTempo'  => $this->input->post('JthTempo') == "" ? null : $this->input->post('JthTempo'),
            'Kode_Bank'     => $this->input->post('Kode_Bank') == "" ? null : $this->input->post('Kode_Bank'),
            'No_Ref'        => $this->input->post('No_Ref') == "" ? null : $this->input->post('No_Ref')
        ];
        $where = ['No_Transaksi' => $this->input->post('No_Transaksi')];
        $query = $this->m_pos->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'Invoice'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk80mm.pdf', '31');
    }
}
