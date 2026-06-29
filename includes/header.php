<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= url('dashboard') ?>">
                <i class="bi bi-shield-check"></i> <?= APP_SHORT_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('dashboard') ?>">
                            <i class="bi bi-house"></i> Dashboard
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="masterDataDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-database"></i> Data Master
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= url('master/izin') ?>">Master Izin</a></li>
                            <li><a class="dropdown-item" href="<?= url('master/persyaratan') ?>">Master Persyaratan</a></li>
                            <li><a class="dropdown-item" href="<?= url('master/sinonim') ?>">Kamus Sinonim</a></li>
                            <li><a class="dropdown-item" href="<?= url('master/kriteria') ?>">Kriteria TOPSIS</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('permohonan') ?>">
                            <i class="bi bi-file-earmark-text"></i> Permohonan
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'verifikator'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('verifikasi') ?>">
                            <i class="bi bi-clipboard-check"></i> Verifikasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('topsis') ?>">
                            <i class="bi bi-calculator"></i> TOPSIS
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="laporanDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-graph-up"></i> Laporan
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= url('laporan/permohonan') ?>">Laporan Permohonan</a></li>
                            <li><a class="dropdown-item" href="<?= url('laporan/topsis') ?>">Laporan TOPSIS</a></li>
                            <li><a class="dropdown-item" href="<?= url('laporan/audit') ?>">Audit Log</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= $_SESSION['user_nama'] ?? 'User' ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= url('profil') ?>"><i class="bi bi-person"></i> Profil</a></li>
                            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                            <li><a class="dropdown-item" href="<?= url('users') ?>"><i class="bi bi-people"></i> Kelola User</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <?php
        $flash = getFlashMessage();
        if ($flash):
        ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
