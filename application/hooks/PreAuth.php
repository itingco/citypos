<?php

class PreAuth
{
    function checkAuth()
    {
        $_CI = &get_instance();

        // ambil controller & method sekarang
        $controller = $_CI->uri->rsegment(1) ?? '';
        $method     = $_CI->uri->rsegment(2) ?? '';

        // ============================
        // 0. HALAMAN / CONTROLLER YANG DI-BYPASS PENUH
        // ============================
        $publicPages = [
            'Mobile_C',
            'Login',
            'RiwayatPenjualan',
            'Mobile_Lap',
        ];

        if (in_array($controller, $publicPages, true)) {
            return;
        }

        // ============================
        // 0.a. BYPASS KHUSUS UNTUK AJAX HARGA QTY
        // ============================
        // semua AJAX yang mengarah ke Qty_Pricing_Produk/getHargaByQty
        // dan Qty_Pricing_Produk/getLevelHargaByKode dilewatkan
        if (
            $_CI->input->is_ajax_request() &&
            $controller === 'Qty_Pricing_Produk' &&
            in_array($method, ['getHargaByKode', 'getLevelHargaByKode', 'getHargaByQty'], true)
        ) {
            // tidak cek login/menu, langsung lolos
            return;
        }

        // ============================
        // 1. WAJIB LOGIN
        // ============================
        if (empty($_CI->session->userdata['logged_in'])) {
            redirect(base_url('Login'));
            return;
        }

        $idUser = (int) ($_CI->session->userdata['logged_in']['Id_User'] ?? 0);

        // ============================
        // 2. SUPER ADMIN (ID 1) BEBAS
        // ============================
        if ($idUser === 1) {
            return;
        }

        // ============================
        // 3. PENGECUALIAN KHUSUS USER TERTENTU
        // ============================
        // contoh: user 117 boleh akses All_Void semua method
        if ($idUser === 117 && $controller === 'All_Void') {
            return;
        }

        // ============================
        // 4. CEK AKSES BERDASARKAN MENU
        // ============================
        $menu      = $_CI->session->menu_user ?? [];
        $menuLinks = is_array($menu) ? array_column($menu, 'Link') : [];

        if (!in_array($controller, $menuLinks, true)) {
            // NON-AJAX → pakai alert + redirect (seperti biasa)
            if (!$_CI->input->is_ajax_request()) {
                echo "<script type='text/javascript'>
                        alert('Anda Tidak Memiliki Akses ke {$controller}');
                        window.location = '" . base_url('Home') . "';
                      </script>";
            } else {
                // AJAX → jangan kirim <script>, tapi JSON
                header('Content-Type: application/json');
                echo json_encode([
                    'status' => false,
                    'msg'    => 'Anda tidak memiliki akses ke ' . $controller,
                ]);
            }
            exit;
        }
    }
}
