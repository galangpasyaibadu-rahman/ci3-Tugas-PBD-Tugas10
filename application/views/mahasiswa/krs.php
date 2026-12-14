<?php $this->load->view('mahasiswa/partials/header'); ?>

<div class="panel-box">
    <div class="head">
        <span><i class="bi bi-journal-text"></i> Kartu Rencana Studi</span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
    <div class="p-3 pt-0">
        <div class="row g-3">
            <div class="col-md-4 col-xl-2">
                <div class="info-label">NIM</div>
                <div class="info-value"><?= html_escape($mahasiswa['nim']); ?></div>
            </div>
            <div class="col-md-8 col-xl-3">
                <div class="info-label">Nama</div>
                <div class="info-value"><?= html_escape($mahasiswa['nama']); ?></div>
            </div>
            <div class="col-md-4 col-xl-2">
                <div class="info-label">Program Studi</div>
                <div class="info-value"><?= html_escape($mahasiswa['prodi']); ?></div>
            </div>
            <div class="col-md-4 col-xl-1">
                <div class="info-label">Kelas</div>
                <div class="info-value"><?= html_escape($mahasiswa['kelas']); ?></div>
            </div>
            <div class="col-md-4 col-xl-2">
                <div class="info-label">Semester</div>
                <div class="info-value"><?= html_escape($mahasiswa['semester']); ?></div>
            </div>
            <div class="col-md-4 col-xl-2">
                <div class="info-label">Status KRS</div>
                <span class="badge bg-success"><?= html_escape($mahasiswa['status']); ?></span>
            </div>
        </div>
    </div>
</div>

<div class="panel-box">
    <div class="head">Daftar Mata Kuliah</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th class="text-center">SKS</th>
                    <th>Kelas</th>
                    <th>Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($matkul as $m): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= html_escape($m['kode']); ?></td>
                    <td><?= html_escape($m['nama']); ?></td>
                    <td class="text-center"><?= $m['sks']; ?></td>
                    <td><?= html_escape($m['kelas']); ?></td>
                    <td><?= html_escape($m['dosen']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="3" class="text-end">Total SKS</th>
                    <th class="text-center"><?= $total_sks; ?></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<a href="<?= site_url('dashboard'); ?>" class="btn btn-primary no-print"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

<?php $this->load->view('mahasiswa/partials/footer'); ?>