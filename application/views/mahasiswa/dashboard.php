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

        /* Sidebar */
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

        /* Konten */
        .main { margin-left: 230px; }
        .topbar {
            background: #fff; padding: 14px 24px; border-left: 3px solid #e9595b;
            display: flex; justify-content: space-between; align-items: center;
        }
        .topbar h5 { margin: 0; font-weight: 500; letter-spacing: .5px; }
        .badge-sem { background: #f9ece9; color: #333; font-family: monospace; font-weight: 400; padding: 6px 10px; }
        .crumb { background: #fff; margin: 14px 15px; padding: 10px 14px; font-size: 13px; }
        .crumb i, .crumb a { color: #e9595b; text-decoration: none; }

        /* Kartu statistik */
        .stat { color: #fff; padding: 14px 16px 0; border-radius: 2px; position: relative; overflow: hidden; height: 128px; }
        .stat small { font-size: 14px; text-transform: uppercase; display: block; }
        .stat .angka { font-size: 24px; font-weight: 700; line-height: 1.3; padding-top: 8px; word-break: break-word; }
        .stat .angka.kecil { font-size: 18px; }
        .stat .bar { position: absolute; left: 0; right: 0; bottom: 0; height: 28px; background: rgba(0,0,0,.1); }
        .stat .ikon { position: absolute; right: 14px; top: 8px; font-size: 64px; opacity: .22; }
        .biru   { background: #5bc0de; }
        .hijau  { background: #a8e6cf; color: #222; }
        .oranye { background: #f4ae4d; color: #222; }
        .merah  { background: #e66150; }

        .stat2 { background: #fff; display: flex; height: 100px; box-shadow: 0 1px 2px rgba(0,0,0,.1); }
        .stat2 .kotak { width: 100px; display: flex; align-items: center; justify-content: center; font-size: 44px; color: #fff; }
        .stat2 .isi { padding: 12px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .stat2 .isi span { font-size: 13px; font-weight: 600; text-transform: uppercase; }
        .stat2 .isi b { text-align: right; font-size: 22px; }

        .panel-box { background: #fff; border-top: 3px solid #3a87ad; box-shadow: 0 1px 2px rgba(0,0,0,.1); }
        .panel-box .head { padding: 12px 16px; font-size: 16px; }

        @media (max-width: 768px) {
            .sidebar { position: static; width: 100%; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand"><span class="logo"><i class="bi bi-mortarboard-fill"></i></span> Akademik</div>

    <a href="<?= site_url('dashboard'); ?>" class="active"><i class="bi bi-house-fill"></i> Home</a>
    <a href="<?= site_url('krs'); ?>"><i class="bi bi-journal-text"></i> KRS</a>
    <a href="<?= site_url('nilai'); ?>"><i class="bi bi-bar-chart-fill"></i> Nilai</a>
    <a href="<?= site_url('jadwal'); ?>"><i class="bi bi-calendar3"></i> Jadwal</a>
    <a href="<?= site_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- KONTEN -->
<div class="main">

    <div class="topbar">
        <h5>UNIVERSITAS PGRI YOGYAKARTA</h5>
        <div>
            <span class="badge-sem rounded"><?= html_escape($mahasiswa['semester']); ?></span>
            <span class="ms-3"><i class="bi bi-person-fill"></i> <?= html_escape($mahasiswa['nama']); ?></span>
        </div>
    </div>

    <div class="crumb">
        <i class="bi bi-speedometer2"></i> <a href="<?= site_url('dashboard'); ?>">Home</a> &nbsp;&gt;&nbsp; Dashboard
    </div>

    <div class="container-fluid px-3 pb-4">

        <!-- Baris 1 -->
        <div class="row g-3 mb-3">
            <div class="col-md-6 col-xl-3">
                <div class="stat biru">
                    <small>NIM</small>
                    <div class="angka"><?= html_escape($mahasiswa['nim']); ?></div>
                    <i class="bi bi-mortarboard-fill ikon"></i>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat hijau">
                    <small>Nama Mahasiswa</small>
                    <div class="angka kecil"><?= html_escape($mahasiswa['nama']); ?></div>
                    <i class="bi bi-person-fill ikon"></i>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat oranye">
                    <small>Program Studi</small>
                    <div class="angka kecil"><?= html_escape($mahasiswa['prodi']); ?></div>
                    <i class="bi bi-pc-display ikon"></i>
                    <div class="bar"></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat merah">
                    <small>Status</small>
                    <div class="angka"><?= html_escape($mahasiswa['status']); ?></div>
                    <i class="bi bi-people-fill ikon"></i>
                    <div class="bar"></div>
                </div>
            </div>
        </div>

        <!-- Baris 2 -->
        <div class="row g-3 mb-3">
            <div class="col-md-6 col-xl-3">
                <div class="stat2">
                    <div class="kotak biru"><i class="bi bi-files"></i></div>
                    <div class="isi">
                        <span>Mata Kuliah di KRS</span>
                        <b><?= $ringkasan['mk']; ?></b>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat2">
                    <div class="kotak hijau text-dark"><i class="bi bi-file-earmark"></i></div>
                    <div class="isi">
                        <span>Total SKS Diambil</span>
                        <b><?= $ringkasan['sks']; ?></b>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat2">
                    <div class="kotak oranye text-dark"><i class="bi bi-star"></i></div>
                    <div class="isi">
                        <span>IPS Terakhir</span>
                        <b><?= $ringkasan['ips']; ?></b>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat2">
                    <div class="kotak merah"><i class="bi bi-star-fill"></i></div>
                    <div class="isi">
                        <span>IPK</span>
                        <b><?= $ringkasan['ipk']; ?></b>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik -->
        <div class="panel-box">
            <div class="head"><i class="bi bi-bar-chart-line"></i> Grafik Indeks Prestasi Semester</div>
            <div class="p-3">
                <canvas id="grafikIps" height="90"></canvas>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafikIps'), {
        type: 'line',
        data: {
            labels: <?= json_encode($grafik_label); ?>,
            datasets: [{
                label: 'IPS',
                data: <?= json_encode($grafik_nilai); ?>,
                borderColor: '#7cb5ec',
                backgroundColor: '#7cb5ec',
                tension: 0.3,
                pointRadius: 5
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { min: 0, max: 4 } }
        }
    });
</script>

</body>
</html>