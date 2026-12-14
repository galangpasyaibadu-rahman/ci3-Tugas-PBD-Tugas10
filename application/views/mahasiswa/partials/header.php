<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #eceff4; font-size: 14px; }

        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0; width: 230px;
            background: #333; color: #fff; overflow-y: auto; z-index: 100;
        }
        .sidebar .brand {
            background: #222; padding: 14px 20px; font-size: 22px; font-weight: 700;
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar .brand span.logo {
            background: #e9595b; width: 34px; height: 34px; border-radius: 4px;
            display: inline-flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .sidebar a {
            display: flex; align-items: center; gap: 12px; padding: 14px 20px;
            color: #fff; text-decoration: none; font-size: 12px;
            font-weight: 600; text-transform: uppercase; border-left: 3px solid transparent;
        }
        .sidebar a:hover { background: #2a2a2a; }
        .sidebar a.active { background: #222; border-left-color: #e9595b; }

        .main { margin-left: 230px; }
        .topbar {
            background: #fff; padding: 14px 24px; border-left: 3px solid #e9595b;
            display: flex; justify-content: space-between; align-items: center;
        }
        .topbar h5 { margin: 0; font-weight: 500; letter-spacing: .5px; }
        .badge-sem { background: #f9ece9; color: #333; font-family: monospace; font-weight: 400; padding: 6px 10px; }
        .crumb { background: #fff; margin: 14px 15px; padding: 10px 14px; font-size: 13px; }
        .crumb i, .crumb a { color: #e9595b; text-decoration: none; }

        .panel-box { background: #fff; border-top: 3px solid #3a87ad; box-shadow: 0 1px 2px rgba(0,0,0,.1); margin-bottom: 16px; }
        .panel-box .head { padding: 12px 16px; font-size: 16px; display: flex; justify-content: space-between; align-items: center; }
        .info-label { color: #777; font-size: 12px; text-transform: uppercase; }
        .info-value { font-weight: 600; }
        .table thead th { background: #f4f6f9; font-size: 12px; text-transform: uppercase; white-space: nowrap; }

        @media (max-width: 768px) {
            .sidebar { position: static; width: 100%; }
            .main { margin-left: 0; }
        }
        @media print {
            .sidebar, .topbar, .crumb, .no-print { display: none !important; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand"><span class="logo"><i class="bi bi-mortarboard-fill"></i></span> Akademik</div>

    <a href="<?= site_url('dashboard'); ?>" class="<?= $aktif == 'dashboard' ? 'active' : ''; ?>"><i class="bi bi-house-fill"></i> Home</a>
    <a href="<?= site_url('krs'); ?>" class="<?= $aktif == 'krs' ? 'active' : ''; ?>"><i class="bi bi-journal-text"></i> KRS</a>
    <a href="<?= site_url('nilai'); ?>" class="<?= $aktif == 'nilai' ? 'active' : ''; ?>"><i class="bi bi-bar-chart-fill"></i> Nilai</a>
    <a href="<?= site_url('jadwal'); ?>" class="<?= $aktif == 'jadwal' ? 'active' : ''; ?>"><i class="bi bi-calendar3"></i> Jadwal</a>
    <a href="<?= site_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main">

    <div class="topbar">
        <h5>UNIVERSITAS PGRI YOGYAKARTA</h5>
        <div>
            <span class="badge-sem rounded">Semester Ganjil 2026/2027</span>
            <span class="ms-3"><i class="bi bi-person-fill"></i> <?= html_escape($this->session->userdata('nama')); ?></span>
        </div>
    </div>

    <div class="crumb">
        <i class="bi bi-speedometer2"></i> <a href="<?= site_url('dashboard'); ?>">Home</a> &nbsp;&gt;&nbsp; <?= html_escape($title); ?>
    </div>

    <div class="container-fluid px-3 pb-4">