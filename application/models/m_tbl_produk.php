<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_tbl_produk extends CI_Model
{
    // nama tabel utama TANPA alias
    var $table = 'ta_produk';

    // urutan kolom sesuai index kolom DataTables di controller Produk::getServerData()
    // 0: checkbox (null)
    // 1: Kd_Produk
    // 2: Nama_Produk
    // 3: Keterangan
    // 4: tombol "Cek Detail" (null)
    // 5: Ket_Kategori
    // 6: Satuan
    // 7: Merek
    // 8: Safety_Stok
    // 9: Diskon
    // 10: Gambar (null)
    var $column_order  = [
        null,
        'A.Kd_Produk',
        'A.Nama',
        'A.Keterangan',
        null,
        'B.Keterangan',
        'A.Satuan',
        'A.Merek',
        'A.Safety_Stok',
        'A.Diskon',
        null
    ];

    // kolom yang boleh di-search
    var $column_search = [
        'A.Kd_Produk',
        'A.Nama',
        'A.Keterangan',
        'B.Keterangan',
        'A.Merek'
    ];

    // default order
    var $order = ['A.Kd_Produk' => 'ASC'];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Build query dasar untuk server-side DataTables
     */
    private function _get_datatables_query()
    {
        $this->db->select('
            A.Id,
            A.Kd_Produk,
            A.Nama           AS Nama_Produk,
            A.Harga,
            A.Harga_1,
            A.Harga_2,
            A.Harga_3,
            A.Harga_4,
            A.Harga_5,
            A.Harga_6,
            A.Keterangan,
            A.Jenis,
            A.Kd_Kategori,
            B.Keterangan      AS Ket_Kategori,
            A.Satuan,
            A.Safety_Stok,
            A.Diskon,
            A.Merek,
            A.Url_Img,
            A.Spesification
        ');
        $this->db->from($this->table . ' A');
        $this->db->join('ref_kategori_produk B', 'A.Kd_Kategori = B.Kd_Kategori', 'LEFT');

        // ====== SEARCH dari DataTables ======
        $searchValue = $_POST['search']['value'] ?? '';

        if ($searchValue !== '') {
            $this->db->group_start();
            $i = 0;
            foreach ($this->column_search as $item) {
                if ($i === 0) {
                    $this->db->like($item, $searchValue);
                } else {
                    $this->db->or_like($item, $searchValue);
                }
                $i++;
            }
            $this->db->group_end();
        }

        // ====== ORDER dari DataTables ======
        if (isset($_POST['order'])) {
            $colIdx = (int) $_POST['order'][0]['column'];
            $dir    = $_POST['order'][0]['dir'] === 'asc' ? 'ASC' : 'DESC';

            if (isset($this->column_order[$colIdx]) && $this->column_order[$colIdx] !== null) {
                $this->db->order_by($this->column_order[$colIdx], $dir);
            }
        } else {
            // default order
            foreach ($this->order as $col => $dir) {
                $this->db->order_by($col, $dir);
            }
        }
    }

    /**
     * Ambil data untuk DataTables (dengan limit)
     */
    public function get_datatables()
    {
        $this->_get_datatables_query();

        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $length = (int) $_POST['length'];
            $start  = (int) $_POST['start'];
            $this->db->limit($length, $start);
        }

        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Hitung total baris SETELAH filter/search
     * (pakai COUNT(*), bukan SELECT * → aman memory)
     */
    public function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db->count_all_results();
    }

    /**
     * Hitung total semua baris (tanpa filter)
     */
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }

    /**
     * Ambil 1 produk by Kd_Produk
     */
    public function getProdukByItemCode($itemCode)
    {
        return $this->db
            ->where('Kd_Produk', $itemCode)
            ->get($this->table)
            ->row();
    }

    /**
     * Cek apakah item boleh dapat disc store (not_get_disc_store = 0)
     */
    public function item_can_get_disc_store($kd_produk)
    {
        $item = $this->db
            ->where('Kd_Produk', $kd_produk)
            ->where('not_get_disc_store', 0)
            ->get($this->table)
            ->row();

        return $item ? true : false;
    }
}
