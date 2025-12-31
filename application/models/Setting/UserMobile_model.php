<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UserMobile_model extends CI_Model
{
    //Get All Data
    public function getData()
    {
        $this->db->select('A.Id_User, A.Username, A.Password, A.Nama, A.Email, A.Kd_Level, A.Status, A.Id_Toko, B.Nama_Toko, A.Url_Img');
        $this->db->join('ref_toko B', 'A.Id_Toko = B.Id_Toko', 'LEFT');
        return $this->db->get('ap_user_mobile A')->result_array();
    }

    public function getEdit($Id)
    {
        $this->db->where('Id_User', $Id);
        return $this->db->get('ap_user_mobile')->result_array();
    }
}
