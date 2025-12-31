<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	function __construct()
    {
        parent::__construct();
		$this->load->model('m_user');
    }

    public function index()
    {
        $dataheader['judul']    = 'Login Sistem';
        $dataheader['css']      = ''; // 
        $datafooter['js']       = ''; // 

        $this->load->view('templates/headerlogin', $dataheader);
        $this->load->view('page/v_login');
        $this->load->view('templates/footerlogin', $datafooter);
    }

    public function authLogin()
    {
        $user = htmlspecialchars($this->input->post('Username'));
        $pass = $this->input->post('Password');
		// echo json_encode(['user' => $user, 'pass' => $pass]);

        $dataUser = $this->db->get_where('ap_user', ['Username' => $user])->row_array();

        // Check Data User
        if ($dataUser) {
            //Check Status User
            if ($dataUser['Status'] == 1) {
                // Check Password User
                if (password_verify($pass, $dataUser['Password'])) {
                    $this->db->select('Link');
                    $this->db->from('ap_user_akses A');
                    $this->db->join('ap_menu B', 'A.Id_Menu = B.Id_Menu', 'INNER');
                    $this->db->where('A.Id_User', $dataUser['Id_User']);
                    $this->db->where('Link !=', '#');
                    $Menu = $this->db->get()->result_array();
                    $idGerai = $dataUser['id_Gerai'] ?? ($dataUser['id_gerai'] ?? null);

					$datasession = [
					'Id_User'  => $dataUser['Id_User'],
					'Username' => $dataUser['Username'],
					'Nama'     => $dataUser['Nama'],
					'Url_Img'  => $dataUser['Url_Img'],
					'id_gerai' => $idGerai,
					];

					$where = ['Id_User' => $dataUser['Id_User']];
					$data   = [
						'keysTab'=> ''
					];
					$this->m_user->editData($where, $data);


                    $this->session->set_userdata('logged_in', $datasession);
                    $this->session->set_userdata('menu_user', $Menu);

                    $data['Status'] = true;
                    $data['Msg']    = 'Create Session . . .';
                    echo json_encode($data);
                    die;
                } else {
                    $data['Status']     = false;
                    $data['Msg']        = 'Password Salah !!!';
                    echo json_encode($data);
                    die;
                }
            } else {
                $data['Status']     = false;
                $data['Msg']        = 'User Sudah Non Aktif !!!, Hubungin Admin';
                echo json_encode($data);
                die;
            }
        } else {
            $data['Status']     = false;
            $data['Msg']        = 'User Tidak Ditemukan';
            echo json_encode($data);
            die;
        }
    }

    public function MobileAuth()
    {
        $postedContent = json_decode(file_get_contents("php://input"));
        $user = $postedContent->Username;
        $pass = $postedContent->Password;

        $dataUser = $this->db->get_where('ap_user', ['Username' => $user])->row_array();

        // Check Data User
        if ($dataUser) {
            //Check Status User
            if ($dataUser['Status'] == 1) {
                // Check Password User
                if (password_verify($pass, $dataUser['Password'])) {

                    $data['Status'] = true;
					$data['Nama']   = $dataUser['Nama'];
					$data['id_Gerai']   = $dataUser['id_Gerai'];
					$data['Id_User'] = $dataUser['Id_User'];
                    $data['Msg']    = 'Create Session . . .';
					$datasession = [
                        'Id_User'   => $dataUser['Id_User'],
                        'Username'  => $dataUser['Username'],
                        'Nama'      => $dataUser['Nama'],
                        'Url_Img'   => $dataUser['Url_Img'],
						'id_gerai' => $dataUser['id_Gerai'],
                    ];
					$this->session->set_userdata('logged_in', $datasession);
                    echo json_encode($data);
                    die;
                } else {
                    $data['Status']     = false;
                    $data['Msg']        = 'Password Salah !!!';
                    echo json_encode($data);
                    die;
                }
            } else {
                $data['Status']     = false;
                $data['Msg']        = 'User Sudah Non Aktif !!!, Hubungin Admin';
                echo json_encode($data);
                die;
            }
        } else {
            $data['Status']     = false;
            $data['Msg']        = 'User Tidak Ditemukan';
            echo json_encode($data);
            die;
        }
    }

    public function out()
    {
        session_unset();
        session_destroy();
        redirect('login', 'refresh');
    }
}
