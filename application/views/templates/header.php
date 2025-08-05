<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FTL GYM</title>
    <link rel="shortcut icon" href="<?php echo base_url('images/logo.png'); ?>">

    <!-- Bootstrap -->
    <link href="<?= base_url('assets/') ?>vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?= base_url('assets/') ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?= base_url('assets/') ?>vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?= base_url('assets/') ?>vendors/iCheck/skins/flat/green.css" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="<?= base_url('assets/') ?>build/css/custom.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/') ?>build/js/jquery-3.6.4.min.js">
    <script src="<?= base_url('assets/') ?>build/js/jquery-3.6.4.min.js"></script>
</head>
<style>
    .top_nav {
        background: linear-gradient(90deg, #005c97 0%, #363795 100%);
        /* You can adjust the colors above as needed */
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .navbar-nav>ul,
    .navbar-nav>li,
    .navbar-nav>li>a,
    .navbar-nav .dropdown-menu {
        background: transparent !important;
        color: #fff !important;
    }

    .nav_menu {
        background: linear-gradient(90deg, #11191A 0%, #296377 100%);
        color: #fff;
    }

    .btn-custom-cancel {
        background: #FFDCDC;
        color: #4A8394;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 24px;
        transition: background 0.2s, color 0.2s;
    }

    .btn-custom-cancel:hover {
        background: #ffb3b3;
        color: #2d5a6c;
    }

    .btn-custom-save {
        background: #4A8394;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        padding: 8px 24px;
        transition: background 0.2s, color 0.2s;
    }

    .btn-custom-save:hover {
        background: #37606e;
        color: #fff;
    }
</style>