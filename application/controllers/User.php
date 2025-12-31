<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_user');
    }

    public function index()
    {
        $dataheader['judul']    = 'Manajemen User';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_user.js'; // 
        $dataheader['Data']     = addMenu();

        $this->db->where('Kd_Level !=', 0);
        $data['Level'] = $this->db->get('ap_level_user')->result_array();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_user', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function akses($Id)
    {
        $dataheader['judul']    = 'Akses';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = 's_akses.js'; // 
        $dataheader['Data']     = addMenu();

        $qMenu  = $this->m_menu->listMenu();
        $userMenu = $this->m_menu->listMenuById($Id);
        $count  = 0;
        $Data['Tampil'] = "";

        for ($b = 0; $b < count($qMenu); $b++) {
            if (in_array($qMenu[$b]['Id_Menu'], array_column($userMenu, 'Id_Menu'))) {
                $checked = 'checked';
            } else {
                $checked = NULL;
            }

            $Kd_Aksi = '';
            $Aksi = explode(',', $qMenu[$b]['Kd_Aksi']);

            $Ak = [];

            $Ac = $this->m_menu->listAksiById($Id, $qMenu[$b]['Id_Menu']);
            if ($Ac) {
                $Ak = explode(',', $Ac[0]['Kd_Aksi']);
            }

            if (in_array(1, $Aksi)) {
                $CekAk = (in_array(1, $Ak)) ? 'checked' : null;
                $Kd_Aksi .= '<input class="cekAction" type="checkbox" name="action[' . $qMenu[$b]['Id_Menu'] . '][]" value="1" data-caption="Tambah" ' . $CekAk . '> Tambah';
            }
            if (in_array(2, $Aksi)) {
                $CekAk = (in_array(2, $Ak)) ? 'checked' : null;
                $Kd_Aksi .= '<input class="cekAction" type="checkbox" name="action[' . $qMenu[$b]['Id_Menu'] . '][]" value="2" data-caption="Edit" ' . $CekAk . '> Edit';
            }
            if (in_array(3, $Aksi)) {
                $CekAk = (in_array(3, $Ak)) ? 'checked' : null;
                $Kd_Aksi .= '<input class="cekAction" type="checkbox" name="action[' . $qMenu[$b]['Id_Menu'] . '][]" value="3" data-caption="Hapus" ' . $CekAk . '> Hapus';
            }

            $Data['Tampil'] .= '
                    <tr>
                        <td data="' . $qMenu[$b]['Id_Menu'] . '">
                            <strong>' . $qMenu[$b]['Nama_Menu'] . '</strong>
                        </td>
                        <td class="">
                            <input type="checkbox" dataID="' . $qMenu[$b]['Id_Menu'] . '" dataParrent="' . $qMenu[$b]['Id_Menu'] . '" class="form-control checkParrent" name="Child[]" value="' . $qMenu[$b]['Id_Menu'] . ',' . $qMenu[$b]['Id_Parrent'] . '" ' . $checked . '>
                        </td>
                        <td class="">
                            ' . $Kd_Aksi . '
                        </td>
                    </tr>
                ';

            $querySub   = $this->m_menu->listSub($qMenu[$b]['Id_Menu']);

            for ($c = 0; $c < count($querySub); $c++) {
                if (in_array($querySub[$c]['Id_Menu'], array_column($userMenu, 'Id_Menu'))) {
                    $checked = 'checked';
                } else {
                    $checked = NULL;
                }

                // Aksi
                $Kd_Aksi_Sub = '';
                $Aksi_Sub = explode(',', $querySub[$c]['Kd_Aksi']);

                // Aksi Cek
                $Aksub = [];
                $acSub = $this->m_menu->listAksiById($Id, $querySub[$c]['Id_Menu']);
                if ($acSub) {
                    $Aksub = explode(',', $acSub[0]['Kd_Aksi']);
                }


                if (in_array(1, $Aksi_Sub)) {
                    $CekAksiSub = (in_array(1, $Aksub)) ? 'checked' : null;
                    $Kd_Aksi_Sub .= '<input actionID="' . $querySub[$c]['Id_Menu'] . '" class="cekAction" type="checkbox" name="action[' . $querySub[$c]['Id_Menu'] . '][]" value="1" ' . $CekAksiSub . '> Tambah';
                }
                if (in_array(2, $Aksi_Sub)) {
                    $CekAksiSub = (in_array(2, $Aksub)) ? 'checked' : null;
                    $Kd_Aksi_Sub .= '<input actionID="' . $querySub[$c]['Id_Menu'] . '" class="cekAction" type="checkbox" name="action[' . $querySub[$c]['Id_Menu'] . '][]" value="2" ' . $CekAksiSub . '> Edit';
                }
                if (in_array(3, $Aksi_Sub)) {
                    $CekAksiSub = (in_array(3, $Aksub)) ? 'checked' : null;
                    $Kd_Aksi_Sub .= '<input actionID="' . $querySub[$c]['Id_Menu'] . '" class="cekAction" type="checkbox" name="action[' . $querySub[$c]['Id_Menu'] . '][]" value="3" ' . $CekAksiSub . '> Hapus';
                }

                $Data['Tampil'] .= '
                    <tr>
                        <td data="' . $querySub[$c]['Id_Menu'] . '"> 
                            <i class="fas fa-arrow-right"></i>
                            ' . $querySub[$c]['Nama_Menu'] . '</td>
                        <td>
                            <input type="checkbox"  dataId="' . $querySub[$c]['Id_Menu'] . '" dataParrent="' . $querySub[$c]['Id_Parrent'] . '" class="form-control checkChild" name="Child[]" value="' . $querySub[$c]['Id_Menu'] . ',' . $querySub[$c]['Id_Parrent'] . '" ' . $checked . '>
                        </td>

                        <td class="">
                            ' . $Kd_Aksi_Sub . '
                        </td>
                    </tr>
                ';
            }
        }
        $Data['Tampil'] .= '<input type="hidden" name="Id" value="' . $Id . '">';

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_akses', $Data);
        $this->load->view('templates/footer', $datafooter);
    }

    public function getData()
    {
        $data = $this->m_user->getData();
        echo json_encode($data);
    }

    public function getEdit($Id)
    {
        $data = $this->m_user->getEdit($Id);
        echo json_encode($data);
    }

    // Simpan Data
    public function saveData()
    {
        $this->form_validation->set_rules('Username', 'Username', 'required');
        $this->form_validation->set_rules('Password', 'Password', 'required');
        $this->form_validation->set_rules('Kd_Level', 'Kd_Level', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Username'      => htmlspecialchars($this->input->post('Username')),
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'Email'         => htmlspecialchars($this->input->post('Email')),
                'Password'      => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
                'Kd_Level'      => htmlspecialchars($this->input->post('Kd_Level')),
                'Id_User_Parrent' => $this->session->userdata['logged_in']['Id_User'],
                'Status'        => htmlspecialchars($this->input->post('Status'))
            ];

            $query = $this->m_user->saveData($data);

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
        $this->form_validation->set_rules('Username', 'Username', 'required');
        $this->form_validation->set_rules('Password', 'Password', 'required');
        $this->form_validation->set_rules('Kd_Level', 'Kd_Level', 'required');

        if ($this->form_validation->run() == false) {
            $result['Msg']       = 'Lengkapi Data';
            $result['Status']    = false;
        } else {
            $data   = [
                'Username'      => htmlspecialchars($this->input->post('Username')),
                'Nama'          => htmlspecialchars($this->input->post('Nama')),
                'Email'         => htmlspecialchars($this->input->post('Email')),
                'Password'      => password_hash($this->input->post('Password'), PASSWORD_DEFAULT),
                'Kd_Level'      => htmlspecialchars($this->input->post('Kd_Level')),
                'Id_User_Parrent' => $this->session->userdata['logged_in']['Id_User'],
                'Status'        => htmlspecialchars($this->input->post('Status'))
            ];

            $where = ['Id_User' => $this->input->post('Id_User')];

            $query = $this->m_user->editData($where, $data); 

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
            $query  = $this->m_user->deleteId($key);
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

    public function saveUserAkses()
    {
        $Menu = $this->input->post('Child');
        $Id   = $this->input->post('Id');

        $this->m_menu->deleteAkses($Id);

        for ($i = 0; $i < count($Menu); $i++) {
            $a  = explode(',', $Menu[$i]);
            $Aksi = isset($this->input->post('action')[$a[0]]) == true ? ($this->input->post('action')[$a[0]]) : '';

            if ($Aksi != '') {
                $Kd_Aksi = implode(',', $Aksi);
            } else {
                $Kd_Aksi = null;
            }

            $data = [
                'Id_User'       => $Id,
                'Id_Menu'       => $a[0], //Id Menu
                'Id_Parrent'    => $a[1], //Id Parrent
                'Kd_Aksi'       => $Kd_Aksi, //Kd_Aksi
                'Tahun'         => date('Y')
            ];
            $hasil = $this->m_user->saveUserAkses($data);
        }

        if ($hasil == true) {
            $result['Msg']       = 'Data Berhasil Disimpan . . .';
            $result['Status']    = true;
        } else {
            $result['Msg']       = $this->db->error()['message'];
            $result['Status']    = false;
        }

        echo json_encode($result);
    }
}
