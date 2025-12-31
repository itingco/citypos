<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_menu');
    }

    public function index()
    {
        $dataheader['judul']    = 'Perusahaan';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_menu.js'; // 
        $dataheader['Data']     = addMenu();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_menu');
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $queryMenu  = $this->m_menu->listMenu();

        foreach ($queryMenu as $key => $val) {

            echo '
                    <tr class="">
                        <td>
                            <input class="pilih" type="checkbox" data-role="checkbox" name="pilih[]" value="' . $val['Id_Menu'] . '.' . $val['Id_Parrent'] . '">
                        </td>
                        <td>
                            ' . $val['Nama_Menu'] . '
                        </td>
                        <td>
                            ' . $val['Link'] . '
                        </td>
                        <td>
                            ' . $val['Kd_Aksi'] . '
                        </td>
                        <td>
                            Aksi
                        </td>
                    </tr>
                ';

            $querySub   = $this->m_menu->listSub($val['Id_Menu']);
            if ($querySub != null) {
                echo '
                    <tr>
                        <td colspan="5">
                            Sub Menu
                        </td>
                    </tr>
                ';
            }

            foreach ($querySub as $value) {
                echo '
                    <tr class="gray light">
                        <td>
                            <input class="pilih" type="checkbox" data-role="checkbox" name="pilih[]" value="' . $value['Id_Menu'] . '.' . $value['Id_Parrent'] . '">
                        </td>
                        <td>
                            <i class="mif-chevron-right"></i>
                            ' . $value['Nama_Menu'] . '
                        </td>
                        <td>
                            ' . $value['Link'] . '
                        </td>
                        <td>
                            ' . $value['Kd_Aksi'] . '
                        </td>
                        <td>
                            Aksi
                        </td>
                    </tr>
                ';
            }
        }
    }

    public function getIdParrent()
    {
        $data = $this->m_menu->getIdParrent();
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $Data = explode('.', $Id);


        $data = $this->m_menu->getEdit($Data[0], $Data[1]);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Nama_Menu', 'Nama_Menu', 'required');
        $this->form_validation->set_rules('Link', 'Link', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            if ($this->input->post('Kd_Aksi')) {
                $Kd_Aksi = implode(',', $this->input->post('Kd_Aksi'));
            } else {
                $Kd_Aksi = null;
            }

            $data   = [
                'Id_Parrent'    => htmlspecialchars($this->input->post('Id_Parrent')),
                'Nama_Menu'     => htmlspecialchars($this->input->post('Nama_Menu')),
                'Icon'          => htmlspecialchars($this->input->post('Icon_Menu')),
                'Link'          => htmlspecialchars($this->input->post('Link')),
                'Urut'          => htmlspecialchars($this->input->post('Urut')),
                'Kd_Aksi'       => $Kd_Aksi
            ];

            $query = $this->m_menu->saveData($data);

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
        $this->form_validation->set_rules('Nama_Menu', 'Nama_Menu', 'required');
        $this->form_validation->set_rules('Link', 'Link', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            if ($this->input->post('Kd_Aksi')) {
                $Kd_Aksi = implode(',', $this->input->post('Kd_Aksi'));
            } else {
                $Kd_Aksi = null;
            }

            $data   = [
                'Id_Parrent'    => htmlspecialchars($this->input->post('Id_Parrent')),
                'Nama_Menu'     => htmlspecialchars($this->input->post('Nama_Menu')),
                'Icon'          => htmlspecialchars($this->input->post('Icon_Menu')),
                'Link'          => htmlspecialchars($this->input->post('Link')),
                'Urut'          => htmlspecialchars($this->input->post('Urut')),
                'Kd_Aksi'       => $Kd_Aksi
            ];

            $where = ['Id_Menu' => $this->input->post('Id_Menu')];

            $query = $this->m_menu->editData($where, $data);

            if ($query == true) {
                $result['Msg']       = 'Edit Success';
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
            $Id    = explode('.', $key);

            $query  = $this->m_menu->deleteId($Id[0]);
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
}
