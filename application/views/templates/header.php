<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!doctype html>
<html lang="en">

<head>
    <!-- meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Kasir">
    <meta name="author" content="ShiroNeko">
    <meta name="category" content="Kasir">

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="<?= base_url('include/metro4/css/metro-all.css') ?>">
    <!-- Semantic UI CSS -->
    <link rel="stylesheet" href="<?= base_url('include/semantic-ui/components/transition.css') ?>">
    <link rel="stylesheet" href="<?= base_url('include/semantic-ui/components/dimmer.css') ?>">
    <link rel="stylesheet" href="<?= base_url('include/semantic-ui/components/modal.css') ?>">

    <!-- Sweet Alert 2 CSS -->
    <link rel="stylesheet" href="<?= base_url('include/sweetAlert2/sweetalert2.min.css') ?>">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?= base_url('include/animate.css') ?>">
    <!-- Icon Fontawesome CSS -->
    <!-- <link rel="stylesheet" href="<?= base_url('include/fontawesome/css/all.min.css') ?>"> -->

    <!-- Select2 -->
    <link rel="stylesheet" href="<?= base_url('include/select2/css/select2.css') ?>">
    <link rel="stylesheet" href="<?= base_url('include/select2/css/select2-bootstrap4.css') ?>">
    <!-- Custom styles for this page -->
    <link rel="stylesheet" href="<?= base_url('include/DataTables/css/buttons.dataTables.min.css') ?>">
    <!-- <link rel="stylesheet" href="<?= base_url('include/DataTables/css/jquery.dataTables.css') ?>"> -->
    <!-- <link rel="stylesheet" href="<?= base_url('include/DataTables/css/dataTables.foundation.css') ?>"> -->
    <!-- Jquery UI -->
    <link rel="stylesheet" href="<?= base_url('include/jquery-ui-1.12.1.custom/jquery-ui.css') ?>">
    <!-- Tooltip -->
    <link rel="stylesheet" href="<?= base_url('include/tooltip/css/tooltipster.bundle.css') ?>">

    <!-- Chart CSS -->
    <link rel="stylesheet" href="<?= base_url('include/highchart/css/highcharts.css') ?>">
    <!-- Costum CSS -->
    <link rel="stylesheet" href="<?= base_url('include/css/css_base.css') ?>">

    <?php if ($css == '') : ?>

    <?php else : ?>
        <link rel="stylesheet" href="<?= base_url('include/css/' . $css . '') ?>">
    <?php endif ?>

	<meta name="base-url" content="<?php echo base_url(); ?>">

    <title><?= $judul ?></title>
    <!-- <link rel="icon" type="image/png" href="<?= base_url('file/app/icon-2.png') ?>"> -->
</head>

<!-- <body class="" oncontextmenu="return false" onselectstart="return false" ondragstart="return false" > -->
<body class=""  >
    <div class="pre-loader">
        <img class="gif-preloader" src="<?= base_url('file/app/gif/pre-loader-3.gif') ?>" alt="">
    </div>
    <div class="asside-left">
        <div class="side-acc text-center">
            <div class="header-acc mb-4">
                <img src="<?= base_url('file/app/logo-menu.png') ?>" alt="Logo">
            </div>
            <div class="img-acc">
                <?php
                if (isset($this->session->logged_in['Url_Img'])) {
                    $url = $this->session->logged_in['Url_Img'];
                } else {
                    $url = 'icon-user.png';
                }
                ?>
                <img src="<?= base_url('file/app/img-acc/' . $url) ?>" alt="" class="img-icon-acc">
            </div>
            <div class="detail-acc">
                <p><?= $this->session->logged_in['Nama'] ?></p>
            </div>
        </div>

        <div class="asside-menu">
            <ul class="sidenav-m3 full-width">
                <?php foreach ($Data as $da) : ?>
                    <?php if (count($da[0]) == 0) : ?>
                        <li class="stick-left">
                            <a class="" href="<?= $da['Link'] ?>"><span class="icon <?= isset($da['Icon']) ? $da['Icon'] : 'mif-home' ?>"></span><?= $da['Nama_Menu'] ?></a>
                        </li>
                    <?php else : ?>
                        <li class="stick-left">
                            <a class="dropdown-toggle" href="#"><span class="icon <?= isset($da['Icon']) ? $da['Icon'] : 'mif-home' ?>"></span><?= $da['Nama_Menu'] ?></a>
                            <ul class="d-menu" data-role="dropdown" style="display: none;">
                                <?php foreach ($da[0] as $sub) : ?>
                                    <li><a href="<?= base_url($sub['Link']) ?>"><?= $sub['Nama_Menu'] ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="asside-top grid bg-orange light">
        <div class="row">
            <div class="cell-lg-2 cell-md-4 cell-sm-4 cell-xsm-4">
                <div class="burger-icon active">
                    <span></span>
                </div>
            </div>
            <div class="offset-lg-8 cell-lg-2 offset-md-4 cell-md-4 offset-sm-4 cell-sm-4 offset-xsm-4 cell-xsm-4">
                <a class="button light full-width" id="context_toggle">System <i class="mif-arrow-drop-down icon"></i></a>
                <ul class="d-menu context full-width" data-role="dropdown" data-toggle-element="#context_toggle">
                    <li><a href="#"><span class="mif-user icon"></span>Profile</a></li>
                    <li><a href="#" id="btn-change-password"><span class="mif-key icon"></span>Change Password</a></li>
                    <li class="divider"></li>
                    <li><a href="<?= base_url('login/out') ?>"><span class="mif-switch icon"></span> Log Out</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <!-- <div class="modal fade" id="modal-ubah-pass" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="form-ubah-pass">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="Old_Password">Password Lama</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="Old_Password" name="Old_Password" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="New_Password">Password Baru</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="New_Password" name="New_Password" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="Re_New_Password">Input Ulang Password Baru</label>
                            <div class="col-sm-8">
                                <input type="password" class="form-control" id="Re_New_Password" name="Re_New_Password" required>
                                <small class="form-text text-info" id="result-cek-ubah"></small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="btn-ubah-pass" form="form-ubah-pass">Save</button>
                </div>
            </div>
        </div>
    </div> -->
    <!--  -->

    <!-- Modal Pembatalan Transaksi -->
    <div class="ui small modal" id="modal-change-password">
        <i class="close close-change-password mif-cross"></i>
        <div class="header">
            Ganti Password
        </div>
        <div class="content">
            <form method="POST" data-role="validator" id="form-change-password">
                <div class="row">
                    <div class="cell-12">
                        <p>Password Lama</p>
                        <input type="password" data-role="input" id="Old-Password" name="Old-Password" autocomplete="off" data-validate="required">
                        <span class="invalid_feedback">
                            Masukan Password Lama
                        </span>
                    </div>

                    <div class="cell-12">
                        <p>Password Baru</p>
                        <input type="password" data-role="input" id="New-Password" name="New-Password" autocomplete="off" data-validate="required">
                        <span class="invalid_feedback">
                            Masukan Password Baru
                        </span>
                    </div>

                    <div class="cell-12">
                        <p>Ulang Password</p>
                        <input type="password" data-role="input" id="Re-Password" name="Re-Password" autocomplete="off" data-validate="required">
                        <span class="invalid_feedback">
                            Ulang Password Baru
                        </span>
                        <div class="msg-error">

                        </div>
                    </div>

                </div>
            </form>
        </div>
        <div class="actions">
            <button type="submit" class="btn-change-password ui button primary" id="btn-change-password" form="form-change-password">Simpan Perubahan</button>
        </div>
    </div>
    <!-- Akhir Modal -->
