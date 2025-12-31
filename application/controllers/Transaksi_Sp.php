<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_Sp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_transaksi_sp');
        $this->load->model('m_tbl_stok_sp');
        $this->load->model('m_tbl_service_sp');
    }

    public function index()
    {
        $dataheader['judul']    = 'Transaksi Sparepart';
        $dataheader['css']      = 'css_transaksi_sp.css'; // 
        $datafooter['js']       = 's_transaksi_sp.js'; // 
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Pembayaran']     = $this->db->get('ref_pembayaran')->result_array();
        $data['Customer']       = $this->db->get('ta_customer')->result_array();
        $data['Karyawan']       = $this->db->get('ta_karyawan')->result_array();
        $data['Bank']           = $this->db->get('ref_bank')->result_array();
        $data['Order']          = $this->m_transaksi_sp->getOrder();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_transaksi_sp', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getDataStok()
    {
        $key = $this->input->post('key');

        $data = $this->m_transaksi_sp->getProduk($key);
        echo json_encode($data);
    }

    public function getServerData()
    {
        $list = $this->m_tbl_stok_sp->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $Num = 1;
        foreach ($list as $field) {
            $url = ($field->Url_Img) == '' || ($field->Url_Img) == null ? 'no-img.jpg' : $field->Url_Img;

            $row = array();
            $row[] = $Num++;
            $row[] = $field->Kd_Produk;
            $row[] = $field->Nama;
            $row[] = $field->Sisa_Stok;

            $Numb = 1;
            $arr_H = explode(';', $field->Harga);
            $output_h = "";
            for ($h = 0; $h < count($arr_H); $h++) {

                if ($arr_H[$h] != 0) {
                    $output_h .= '<p>Harga ' . $Numb++ . ' : Rp. ' . number_format($arr_H[$h], 2, '.', ',') . '</p>';
                }
                // $output_h .= '<p>Harga ' . $Numb++ . ' : ' . $arr_H[$h] . '</p>';
            }
            $out_h = $output_h == "" ? '<p>Belum Ada Harga</p>' : $output_h;
            $row[] = '<button class="button m-1" data-role="popover" data-popover-text="' . $out_h . '" data-popover-trigger="focus" data-popover-hide="0"> Cek Harga</button>';

            $row[] = '<a href="#" class="button primary pilih-produk" dataImg="' . $url . '" dataID="' . $field->Kd_Produk . '" dataNama="' . $field->Nama . '" dataHarga="' . $field->Harga . '" dataStok="' . $field->Sisa_Stok . '" dataDiskon="' . $field->Diskon . '">Pilih</a>';


            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->m_tbl_stok_sp->count_all(),
            "recordsFiltered" => $this->m_tbl_stok_sp->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);
    }

    public function getServerData2()
    {
        $list = $this->m_tbl_service_sp->get_datatables();
        $data = array();
        $no = $_POST['start'];
        $Num = 1;
        $Sisa_Stok = 1;
        $Diskon = 0;
        foreach ($list as $field) {
            // $url = ($field->Url_Img) == '' || ($field->Url_Img) == null ? 'no-img.jpg' : $field->Url_Img;
            $url = null;

            $row = array();
            $row[] = $Num;
            $row[] = $field->Kd_Paket;
            $row[] = $field->Nama;
            $row[] = $Sisa_Stok; //Stok Service

            $Numb = 1;
            $Harga = ceil($field->Harga_Jual);
            $output_h = '<p>Harga : Rp. ' . number_format($field->Harga_Jual, 2, '.', ',') . '</p>';

            $out_h = $output_h == "" ? '<p>Belum Ada Harga</p>' : $output_h;
            $row[] = '<button class="button m-1" data-role="popover" data-popover-text="' . $out_h . '" data-popover-trigger="focus" data-popover-hide="0"> Cek Harga</button>';

            $row[] = '<a href="#" class="button primary pilih-produk" dataImg="' . $url . '" dataID="' . $field->Kd_Paket . '" dataNama="' . $field->Nama . '" dataHarga="' . $Harga . '" dataStok="' . $Sisa_Stok . '" dataDiskon="' . $Diskon . '">Pilih</a>';


            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->m_tbl_service_sp->count_all(),
            "recordsFiltered" => $this->m_tbl_service_sp->count_filtered(),
            "data" => $data,
        );
        //output dalam format JSON
        echo json_encode($output);
    }

    public function getData()
    {
        $Status = $this->input->post('Status');
        $data = $this->m_transaksi_sp->getData($Status);
        echo json_encode($data);
    }

    public function getRincOrder()
    {
        $No     = $this->input->post('No');
        $data   = $this->m_transaksi_sp->getRincOrder($No);
        echo json_encode($data);
    }

    public function getDataCetak()
    {
        $Id = $this->input->post('No_Transaksi');
        $data = $this->m_transaksi_sp->getDataCetak($Id);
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

            $query = $this->m_transaksi_sp->editData($where, $data);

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
        $this->db->from('ta_transaksi_sp A');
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
        $this->db->from('ta_transaksi_sp A');
        $this->db->join('ta_rinc_transaksi_sp B', 'A.No_Transaksi = B.No_Transaksi', 'LEFT');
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
                'Id_Karyawan'   => htmlspecialchars($this->input->post('Id_Karyawan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_transaksi_sp->saveData($data);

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
                            'Kategori'      => htmlspecialchars($this->input->post('Kategori')[$i]),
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


                        $query = $this->m_transaksi_sp->saveDetail($data2);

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

            $query = $this->m_transaksi_sp->editData($where, $data);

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
            $query  = $this->m_transaksi_sp->cancelData($key);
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
            $query  = $this->m_transaksi_sp->deleteDetail($key);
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
            $KodeAwal = $this->db->get('ta_transaksi_sp')->row('No_Terima');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_transaksi_sp->cekKode($Kode);
            }
        } else {
            $query = $this->m_transaksi_sp->cekKode($Kode);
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


                $query = $this->m_transaksi_sp->saveDetail($data2);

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

            $query = $this->m_transaksi_sp->editDetail($where, $data);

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
        $this->db->from('ta_sparepart A');
        $this->db->join('ta_rinc_penerimaan_sp B', 'A.Kd_Produk = B.Kd_Produk', 'LEFT');
        $this->db->where('A.Barcode', $Kode);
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

    public function struk1_sp()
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
        $query = $this->m_transaksi_sp->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'Struk58mm_Sp'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk50mm.pdf', '31'); // "Nama File", "Format Report"
    }

    public function struk2_sp()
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
        $query = $this->m_transaksi_sp->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'Struk80mm_Sp'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->SetParameterField(3, (int) $Bayar);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk80mm.pdf', '31');
    }

    public function struk3_sp()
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
        $query = $this->m_transaksi_sp->editData($where, $data);

        $this->load->library('crystalreport', array('file' => 'Invoice_Sp'));
        $this->crystalreport->ClearData();
        $this->crystalreport->SetConnectionTable(1);
        $this->crystalreport->SetParameterField(1, (string) $this->input->post('No_Transaksi'));
        $this->crystalreport->SetParameterField(2, (string) $this->session->userdata['logged_in']['Id_User']);
        $this->crystalreport->CollectReport();

        $this->crystalreport->generateReport('Struk80mm.pdf', '31');
    }
}
