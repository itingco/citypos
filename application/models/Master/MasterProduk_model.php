<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MasterProduk_model extends CI_Model
{

    var $table = 'ta_produk A'; //nama tabel dari database
    var $column_order = array('A.Nama', 'A.Keterangan', 'A.Kd_Kategori', 'A.Satuan', 'A.Safety_Stok', 'A.Diskon'); //field yang ada di table user
    var $column_search = array('A.Kd_Produk', 'A.Nama', 'A.Keterangan', 'A.Harga_1', 'A.Harga_2', 'A.Harga_3'); //field yang diizin untuk pencarian 
    var $order = array('Kd_Produk' => 'ASC'); // default order 

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query()
    {

        $this->db->from($this->table);

        $i = 0;

        foreach ($this->column_search as $item) // looping awal
        {
            if ($_POST['search']['value']) // jika datatable mengirimkan pencarian dengan metode POST
            {

                if ($i === 0) // looping awal
                {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        // if (isset($_POST['order'])) {
        //     $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } else if (isset($this->order)) {
        //     $order = $this->order;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }
    }

    function get_datatables()
    {
        $this->db->select('A.Id, A.Kd_Produk, A.Nama AS Nama_Produk, A.Harga, A.Harga_1, A.Harga_2, A.Harga_3, A.Harga_4, A.Harga_5, A.Harga_6, A.Keterangan, A.Jenis, A.Kd_Kategori, B.Keterangan AS Ket_Kategori, A.Satuan, A.Safety_Stok, A.Diskon, A.Merek, A.Url_Img');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori', 'LEFT');

        $this->_get_datatables_query();

        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}
