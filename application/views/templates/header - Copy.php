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
    <link rel="stylesheet" href="<?= base_url('include/materialize/css/materialize.css') ?>">
    <!-- Sweet Alert 2 CSS -->
    <link rel="stylesheet" href="<?= base_url('include/sweetAlert2/sweetalert2.min.css') ?>">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="<?= base_url('include/animate.css') ?>">
    <!-- Icon Fontawesome CSS -->
    <link rel="stylesheet" href="<?= base_url('include/fontawesome/css/all.min.css') ?>">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= base_url('include/select2/css/select2.css') ?>">
    <link rel="stylesheet" href="<?= base_url('include/select2/css/select2-bootstrap4.css') ?>">
    <!-- Custom styles for this page -->
    <link rel="stylesheet" href="<?= base_url('include/datatables/dataTables.bootstrap4.min.css') ?>">
    <!-- Jquery UI -->
    <link rel="stylesheet" href="<?= base_url('include/jquery-ui-1.12.1.custom/jquery-ui.css') ?>">
    <!-- Costum CSS -->
    <link rel="stylesheet" href="<?= base_url('include/css/css_base.css') ?>">

    <?php if ($css == '') : ?>

    <?php else : ?>
        <link rel="stylesheet" href="<?= base_url('include/css/' . $css . '') ?>">
    <?php endif ?>

    <title><?= $judul ?></title>
    <!-- <link rel="icon" type="image/png" href="<?= base_url('file/app/icon-2.png') ?>"> -->
</head>

<body class="">

    <ul id="slide-out" class="sidenav sidenav-fixed grey darken-2">
        <div class="side-acc center-align">
            <div class="header-acc">
                <h3>Welcome</h3>
            </div>
            <div class="img-acc">
                <?php
                if (isset($this->session->logged_in['Url_Img'])) {
                    $url = $this->session->logged_in['Url_Img'];
                } else {
                    $url = 'icon-user.png';
                }
                ?>
                <img src="<?= base_url('file/app/img-acc/' . $url) ?> " alt="" class="img-icon-acc">
            </div>
            <div class="detail-acc">
                <p><?= $this->session->logged_in['Nama'] ?></p>
            </div>
        </div>
        <!-- Create Menu -->
        <?php foreach ($Data as $da) : ?>
            <li class="nav-link">
                <ul class="collapsible">
                    <li>
                        <a class="item-link collapsible-header" href="<?= $da['Link'] ?>"><?= $da['Nama_Menu'] ?></a>
                        <div class="collapsible-body">
                            <ul class="has-nav">
                                <?php foreach ($da[0] as $sub) : ?>
                                    <li><a class="item-link" href="<?= $sub['Link'] ?>"><?= $sub['Nama_Menu'] ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                </ul>
            </li>
        <?php endforeach; ?>
    </ul>

    <nav class="header teal lighten-2">
        <div class="row">
            <div class="col l2 m2 s2">
                <a href="#" data-target="slide-out" class="sidenav-trigger"><i class="fas fa-bars"></i></a>
            </div>
            <div class="col l2 m2 s4 offset-l8 offset-m8 offset-s6 right-align">
                <!-- Dropdown Trigger -->
                <a class='dropdown-trigger btn btn-account mb-2' href='#' data-target='dropdown1'>Account <i class="fas fa-user-circle"></i></a>

                <!-- Dropdown Structure -->
                <ul id='dropdown1' class='dropdown-content'>
                    <li><a href="#!"><i class="fas fa-user"></i> Profil</a></li>
                    <li><a href="#!"><i class="fas fa-lock"></i> Ganti Password</a></li>
                    <li class="divider" tabindex="-1"></li>
                    <li><a href="<?= base_url('login/out') ?> "><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
                </ul>
            </div>
        </div>
    </nav>