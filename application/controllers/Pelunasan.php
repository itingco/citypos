<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelunasan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_pelunasan');
    }

    public function index()
    {
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_pelunasan.js'; // 
        // Create Menu
        $dataheader['Data']     = addMenu();
        $data['Menu']           = isAksi($this->uri->segment(1));

        $data['Bank']           = $this->db->get('ref_bank')->result_array();
        $data['Pembayaran']     = $this->db->get('ref_pembayaran')->result_array();
        $data['Penerimaan']     = $this->m_pelunasan->getPenerimaan();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_pelunasan', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_pelunasan->getData();
        echo json_encode($data);
    }

    public function getDetail($Id)
    {
        $data = $this->m_pelunasan->getDataDetail($Id);
        echo json_encode($data);
    }

    public function getEditDetail($Id)
    {
        $data = $this->m_pelunasan->getEditDetail($Id);
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_pelunasan->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {

        $this->form_validation->set_rules('No_Lunas', 'No_Lunas', 'required');
        $this->form_validation->set_rules('Tgl_Lunas', 'Tgl_Lunas', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {

            $data   = [
                'No_Lunas'      => htmlspecialchars($this->input->post('No_Lunas')),
                'Tgl_Lunas'     => htmlspecialchars($this->input->post('Tgl_Lunas')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_pelunasan->saveData($data);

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
        $this->form_validation->set_rules('No_Lunas', 'No_Lunas', 'required');
        $this->form_validation->set_rules('Tgl_Lunas', 'Tgl_Lunas', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'No_Lunas'      => htmlspecialchars($this->input->post('No_Lunas')),
                'Tgl_Lunas'     => htmlspecialchars($this->input->post('Tgl_Lunas')),
                'Keterangan'    => htmlspecialchars($this->input->post('Keterangan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id')];

            $query = $this->m_pelunasan->editData($where, $data);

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

    public function deleteData()
    {
        $array = $this->input->post('array');

        foreach ($array as $key) {
            $query  = $this->m_pelunasan->deleteId($key);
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
            $query  = $this->m_pelunasan->deleteDetail($key);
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
            $KodeAwal = $this->db->get('ta_pelunasan')->row('No_Lunas');
            if ($Kode == $KodeAwal) {
                $result['Msg']      = '';
                $result['Status']   = false;
                echo json_encode($result);
                die;
            } else {
                $query = $this->m_pelunasan->cekKode($Kode);
            }
        } else {
            $query = $this->m_pelunasan->cekKode($Kode);
        }

        if ($query > 0) {
            $result['Msg']      = 'Kode pelunasan Sudah Digunakan';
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
        $this->form_validation->set_rules('No_Terima', 'No_Terima', 'required');
        $this->form_validation->set_rules('Cara_Pelunasan', 'Cara_Pelunasan', 'required');
        $this->form_validation->set_rules('Nilai_Lunas', 'Nilai_Lunas', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Nilai_Lunas = str_replace('.', '', $this->input->post('Nilai_Lunas'));
            $Fix_Nilai = str_replace(',', '.', $Nilai_Lunas);

            $data   = [
                'Id_Pelunasan'  => htmlspecialchars($this->input->post('Id_Pelunasan')),
                'No_Terima'     => htmlspecialchars($this->input->post('No_Terima')),
                'Cara_Pelunasan' => htmlspecialchars($this->input->post('Cara_Pelunasan')),
                'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
                'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                'Nilai_Lunas'   => $Fix_Nilai,
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Input'    => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Input'     => date('Y-m-d H:i:s')
            ];

            $query = $this->m_pelunasan->saveDetail($data);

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
    public function editDetail()
    {
        $this->form_validation->set_rules('No_Terima', 'No_Terima', 'required');
        $this->form_validation->set_rules('Cara_Pelunasan', 'Cara_Pelunasan', 'required');
        $this->form_validation->set_rules('Nilai_Lunas', 'Nilai_Lunas', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $Nilai_Lunas = str_replace('.', '', $this->input->post('Nilai_Lunas'));
            $Fix_Nilai = str_replace(',', '.', $Nilai_Lunas);

            $data   = [
                'Id_Pelunasan'  => htmlspecialchars($this->input->post('Id_Pelunasan')),
                'No_Terima'     => htmlspecialchars($this->input->post('No_Terima')),
                'Cara_Pelunasan' => htmlspecialchars($this->input->post('Cara_Pelunasan')),
                'Kode_Bank'     => htmlspecialchars($this->input->post('Kode_Bank')),
                'No_Ref'        => htmlspecialchars($this->input->post('No_Ref')),
                'Nilai_Lunas'   => $Fix_Nilai,
                'Catatan'       => htmlspecialchars($this->input->post('Catatan')),
                'User_Update'   => $this->session->userdata['logged_in']['Id_User'],
                'Tgl_Update'    => date('Y-m-d H:i:s')
            ];

            $where = ['Id' => $this->input->post('Id_2')];

            $query = $this->m_pelunasan->editDetail($where, $data);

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

    public function CekSisaPiutang()
    {
        $Nilai = str_replace('.', '', $this->input->post('Nilai'));
        $Nilai_A = str_replace(',', '.', $Nilai);
        $No_Terima = $this->input->post('No_Terima');

        $this->db->select('A.No_Terima, SUM(B.Jml_Harga) AS Nilai');
        $this->db->from('ta_penerimaan A');
        $this->db->JOIN('ta_rinc_penerimaan B', 'A.Id = B.Id_Penerimaan', 'INNER');
        $this->db->where('A.No_Terima', $No_Terima);
        $this->db->group_by('A.No_Terima');
        $Nilai_Piutang = $this->db->get()->result_array();


        $this->db->select('No_Terima, SUM(Nilai_Lunas) AS Nilai_Bayar');
        $this->db->from('ta_rinc_pelunasan');
        $this->db->where('No_Terima', $No_Terima);
        $this->db->group_by('No_Terima');
        $Nilai_Bayar = $this->db->get()->result_array();


        $Data['Utang'] = round($Nilai_Piutang[0]['Nilai'], 2);
        $Data['Bayar'] = isset($Nilai_Bayar[0]['Nilai_Bayar']) ? round($Nilai_Bayar[0]['Nilai_Bayar'], 2) : 0;


        echo json_encode($Data);
    }

    public function GenerateNumber()
    {
        $Data = $this->m_base->generateNumber('ta_pelunasan', 'RCP');

        echo json_encode($Data);
    }
}
