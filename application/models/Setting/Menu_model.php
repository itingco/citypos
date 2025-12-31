<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu_model extends CI_Model
{
    var $table      = 'ap_menu'; /*Tabel User*/
    var $id_table   = 'Id_Menu';

    //Get All Data
    public function getData()
    {
        $this->db->from($this->table);
        return $this->db->get()->result();
    }

    //Get All Data
    public function getEdit($Id_Menu, $Id_Parrent)
    {
        $this->db->where('Id_Menu', $Id_Menu);
        return $this->db->get('ap_menu')->result();
    }

    public function getIdParrent()
    {
        $this->db->where('Id_Parrent', 0);
        $this->db->where('Link', '#');
        return $this->db->get('ap_menu')->result_array();
    }

    //Get Edit Data
    public function getDataEdit($Id)
    {
        $this->db->from($this->table);
        $this->db->where($this->id_table, $Id);
        return $this->db->get()->result();
    }

    // Save Data
    public function saveData($data)
    {
        $query  = $this->db->insert($this->table, $data);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Save Edit Data
    public function editData($where, $data)
    {
        $query = $this->db->update($this->table, $data, $where);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    // Delete Data
    public function deleteId($Id)
    {
        $this->db->where($this->id_table, $Id);
        $query = $this->db->delete($this->table);

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function listMenu()
    {
        $this->db->from($this->table);
        $this->db->where('Id_Parrent', 0);
        return $this->db->get()->result_array();
    }

    public function listMenuById($Id)
    {
        $this->db->select('Id_Menu');
        $this->db->from('ap_user_akses');
        $this->db->where('Id_User', $Id);
        return $this->db->get()->result_array();
    }
    public function listAksiById($Id, $Id_Menu)
    {
        $this->db->select('Kd_Aksi');
        $this->db->from('ap_user_akses');
        $this->db->where('Id_User', $Id);
        $this->db->where('Id_Menu', $Id_Menu);
        return $this->db->get()->result_array();
    }

    public function listSub($Id_Parrent)
    {
        $this->db->from($this->table);
        $this->db->where('Id_Parrent', $Id_Parrent);
        return $this->db->get()->result_array();
    }

    public function listMenuUser($Id_User)
    {
        if ($Id_User == 1) {
            $this->db->from('ap_menu');
            $this->db->where('Id_Parrent', 0);
            $this->db->order_by('Urut', "ASC");
        } else {
            $this->db->from('ap_user_akses A');
            $this->db->join('ap_menu B', 'A.Id_Menu = B.Id_Menu', 'INNER');
            $this->db->where('B.Id_Parrent', 0);
            $this->db->where('A.Id_User', $Id_User);
            $this->db->order_by('B.Urut', "ASC");
        }

        return $this->db->get()->result_array();
    }

    public function listSubMenuUser($Id_User, $Id_Menu)
    {
        if ($Id_User == 1) {
            $this->db->from('ap_menu');
            $this->db->where('Id_Parrent', $Id_Menu);
        } else {
            $this->db->from('ap_user_akses A');
            $this->db->join('ap_menu B', 'A.Id_Menu = B.Id_Menu', 'LEFT');
            $this->db->where('B.Id_Parrent', $Id_Menu);
            $this->db->where('A.Id_User', $Id_User);
        }
        $this->db->order_by('Urut', 'ASC');
        return $this->db->get()->result_array();
    }

    // Delete Data
    public function deleteAkses($Id)
    {
        $this->db->where('Id_User', $Id);
        $query = $this->db->delete('ap_user_akses');

        if (!$query) {
            return false;
        } else {
            return true;
        }
    }

    public function getAksi($Id_User, $Hal)
    {
        if ($Id_User == 1) {
            $this->db->from('ap_menu');
            $this->db->where('Link', $Hal);
        } else {
            $this->db->select('A.Id_User, A.Kd_Aksi');
            $this->db->from('ap_user_akses A');
            $this->db->join('ap_menu B', 'A.Id_Menu = B.Id_Menu', 'LEFT');
            $this->db->where('B.Link', $Hal);
            $this->db->where('A.Id_User', $Id_User);
        }
        return $this->db->get()->result_array();
    }
}
