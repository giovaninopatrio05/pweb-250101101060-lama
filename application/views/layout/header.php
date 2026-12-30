<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
            <div class="ms-auto">
                <span class="me-3"><?= html_escape($this->session->userdata('user_name')) ?></span>
                <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('dashboard') ?>" class="brand-link"><span class="brand-text">PWEB</span></a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">
                    <li class="nav-item">
                        <a href="<?= site_url('dashboard') ?>" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                <a href="<?= site_url('kategori') ?>" class="nav-link">
        <i class="nav-icon bi bi-tags"></i><p>Kategori</p>
    </a>
</li>
<li class="nav-item">
    <a href="<?= site_url('produk') ?>" class="nav-link">
        <i class="nav-icon bi bi-box-seam"></i><p>Produk</p>
    </a>
</li>
                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">
        <div class="app-content pt-3">
            <div class="container-fluid">