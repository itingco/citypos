<?php
// file: application/models/M_data_all_void.php
defined('BASEPATH') or exit('No direct script access allowed');

class M_data_all_void extends CI_Model
{
    private $table = 'ta_transaksi_void_reason';

    /**
     * Ambil semua pengajuan void (default max 1000 row), tanpa kolom/relasi gerai.
     * Tetap join ke ap_user untuk tampilkan nama pembuat & pengubah.
     */
    public function getAll($limit = 1000): array
    {
        return $this->db
            ->select("
                vr.id,
                vr.no_transaksi,
                vr.alasan,
                vr.alasan_approved,
                vr.created_by,
                vr.created_at,
                vr.updated_by,
                vr.updated_at,
                vr.deleted,
                vr.status,

                u.Nama  AS created_name,
                ua.Nama AS updated_name,

                CASE vr.status
                    WHEN 0 THEN 'Pending'
                    WHEN 1 THEN 'Approved'
                    WHEN 2 THEN 'Rejected'
                    ELSE 'Unknown'
                END AS status_text
            ", false)
            ->from($this->table . ' vr')
            ->join('ap_user u',  'vr.created_by = u.Id_User', 'LEFT')
            ->join('ap_user ua', 'vr.updated_by = ua.Id_User', 'LEFT')
            ->where('ISNULL(vr.deleted,0)=0', null, false)
            ->order_by('vr.created_at', 'DESC')
            ->limit((int)$limit)
            ->get()
            ->result_array();
    }

    public function findById($id)
    {
        return $this->db->get_where($this->table, ['id' => (int)$id])->row();
    }
}
