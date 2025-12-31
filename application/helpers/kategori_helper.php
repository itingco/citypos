<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function cekKategori($Kd_Kategori)
{
    $_CI        = &get_instance();
    $Data       = [];
    $Id_User    = $_CI->session->logged_in['Id_User'];
    $query      = $_CI->db->where(['Kd_Kategori' => $Kd_Kategori])->get('ref_kategori_produk')->result();
    return $query[0]->Keterangan;
}
