<?php
defined('BASEPATH') or exit('No direct script access allowed');

class All_Void extends CI_Controller
{
    public $table = "ta_transaksi_void_reason";

    function __construct()
    {
        parent::__construct();
        $this->load->model('m_data_all_void');
        $this->load->database();
    }

    public function index()
    {
        $dataheader['judul']    = 'Daftar Pengajuan Void';
        $dataheader['css']      = '';
        $datafooter['js']       = 's_all_void.js';
        $dataheader['Data']     = addMenu();

        $data['Data'] = $this->m_data_all_void->getAll();

        $this->load->view('templates/header', $dataheader);
        $this->load->view('page/v_all_void_reason', $data);
        $this->load->view('templates/footer', $datafooter);
    }

    /** API: ambil semua data void reason */
    public function getData()
    {
        try {
            $idUser = (int) ($this->session->userdata['logged_in']['Id_User'] ?? 0);
            if ($idUser !== 1 && $idUser !== 117) {
                echo json_encode([]);
                return;
            }

            $data = $this->m_data_all_void->getAll();
            $this->output->set_content_type('application/json')
                         ->set_output(json_encode($data));
        } catch (Exception $e) {
            $this->output->set_content_type('application/json')
                         ->set_output(json_encode(['Status' => false, 'Msg' => $e->getMessage()]));
        }
    }

    /** Helper: ambil satu row void reason */
    private function getVoidRowByNoTrans($noTransaksi)
    {
        return $this->db->select('*')
                        ->from($this->table)
                        ->where('no_transaksi', $noTransaksi)
                        ->get()->row_array();
    }

    /** APPROVE pengajuan void */
    public function approve()
    {
        $noTransaksi      = trim((string)$this->input->post('no_transaksi'));
        $alasanApproved   = trim((string)$this->input->post('alasan_approved')); // opsional catatan saat approve

        if (!$noTransaksi) {
            echo json_encode(['Status' => false, 'Msg' => 'Nomor transaksi tidak valid']);
            return;
        }

        try {
            // 🔎 Cek retur existing
            $this->db->select('A.No_Retur, A.Source, B.No_Ref');
            $this->db->from('ta_retur A');
            $this->db->join('ta_rinc_retur B', 'A.No_Retur = B.No_Retur', 'LEFT');
            $this->db->where('A.Source', '2');
            $this->db->where('B.No_Ref', $noTransaksi);
            $cekRetur = $this->db->get()->num_rows();

            if ($cekRetur > 0) {
                echo json_encode(['Status' => false, 'Msg' => 'Transaksi sudah memiliki surat retur, tidak bisa di-approve.']);
                return;
            }

            // 🔎 Cek status pending
            $rowVoid = $this->getVoidRowByNoTrans($noTransaksi);
            if (!$rowVoid) {
                echo json_encode(['Status' => false, 'Msg' => 'Data pengajuan void tidak ditemukan.']);
                return;
            }
            if ((int)$rowVoid['status'] !== 0) {
                echo json_encode(['Status' => false, 'Msg' => 'Status pengajuan bukan Pending.']);
                return;
            }

            $userId = $this->session->userdata['logged_in']['Id_User'] ?? null;

            $this->db->trans_begin();

            // ✅ Update status & catatan approve
            $updateVoid = $this->db->where('no_transaksi', $noTransaksi)
                ->update($this->table, [
                    'status'           => 1, // Approved
                    'alasan_approved'  => $alasanApproved,   // boleh null/empty
                    'updated_by'       => $userId,
                    'updated_at'       => date('Y-m-d H:i:s')
                ]);

            // ✅ Update transaksi utama (dibatalkan)
            $updateTrans = $this->db->where('No_Transaksi', $noTransaksi)
                ->update('ta_transaksi', [
                    'Status'       => 2, // cancelled
                    'User_Update'  => $userId,
                    'Tgl_Update'   => date('Y-m-d H:i:s')
                ]);

            // ✅ Audit
            $insertAudit = $this->db->insert('ta_transaksi_void_reason_audit', [
                'void_id'       => $rowVoid['id'] ?? null,
                'no_transaksi'  => $noTransaksi,
                'aksi'          => 'Approved',            
                'created_by'    => $userId,
                'created_at'    => date('Y-m-d H:i:s')
            ]);

            if ($this->db->trans_status() === FALSE || !$updateVoid || !$updateTrans || !$insertAudit) {
                $this->db->trans_rollback();
                echo json_encode(['Status' => false, 'Msg' => 'Gagal approve void transaksi']);
                return;
            }

            $this->db->trans_commit();
            echo json_encode(['Status' => true, 'Msg' => 'Transaksi berhasil di-approve & dibatalkan!']);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['Status' => false, 'Msg' => $e->getMessage()]);
        }
    }

    /** REJECT pengajuan void (tolak) */
    public function reject()
    {
        $noTransaksi    = trim((string)$this->input->post('no_transaksi'));
        $alasanReject   = trim((string)$this->input->post('alasan_reject')); // wajib

        if (!$noTransaksi) {
            echo json_encode(['Status' => false, 'Msg' => 'Nomor transaksi tidak valid']);
            return;
        }
        if ($alasanReject === '') {
            echo json_encode(['Status' => false, 'Msg' => 'Alasan penolakan wajib diisi']);
            return;
        }

        try {
            // 🔎 Pastikan data ada & masih pending
            $rowVoid = $this->getVoidRowByNoTrans($noTransaksi);
            if (!$rowVoid) {
                echo json_encode(['Status' => false, 'Msg' => 'Data pengajuan void tidak ditemukan.']);
                return;
            }
            if ((int)$rowVoid['status'] !== 0) {
                echo json_encode(['Status' => false, 'Msg' => 'Status pengajuan bukan Pending.']);
                return;
            }

            $userId = $this->session->userdata['logged_in']['Id_User'] ?? null;

            $this->db->trans_begin();

            // ✅ Update status REJECTED + simpan alasan ke kolom alasan_approved
            $updateVoid = $this->db->where('no_transaksi', $noTransaksi)
                ->update($this->table, [
                    'status'           => 2, // Rejected
                    'alasan_approved'  => $alasanReject,   // simpan alasan penolakan di kolom ini
                    'updated_by'       => $userId,
                    'updated_at'       => date('Y-m-d H:i:s')
                ]);

            // ❗ Tidak mengubah status ta_transaksi (tetap aktif) saat reject

            // ✅ Audit trail
            $insertAudit = $this->db->insert('ta_transaksi_void_reason_audit', [
                'void_id'       => $rowVoid['id'] ?? null,
                'no_transaksi'  => $noTransaksi,
                'aksi'          => 'Rejected',
                'created_by'    => $userId,
                'created_at'    => date('Y-m-d H:i:s')
            ]);

            if ($this->db->trans_status() === FALSE || !$updateVoid || !$insertAudit) {
                $this->db->trans_rollback();
                echo json_encode(['Status' => false, 'Msg' => 'Gagal menolak pengajuan void']);
                return;
            }

            $this->db->trans_commit();
            echo json_encode(['Status' => true, 'Msg' => 'Pengajuan void berhasil ditolak.']);

        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['Status' => false, 'Msg' => $e->getMessage()]);
        }
    }
}
