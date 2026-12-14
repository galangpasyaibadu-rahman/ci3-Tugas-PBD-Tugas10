<?php $this->load->view('mahasiswa/partials/header'); ?>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="panel-box p-3 mb-0">
            <div class="info-label">Mahasiswa</div>
            <div class="info-value"><?= html_escape($mahasiswa['nama']); ?></div>
            <small class="text-muted">NIM <?= html_escape($mahasiswa['nim']); ?></small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel-box p-3 mb-0">
            <div class="info-label">Total SKS</div>
            <div class="info-value fs-4"><?= $total_sks; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel-box p-3 mb-0">
            <div class="info-label">IPS Semester <?= html_escape($mahasiswa['semester']); ?></div>
            <div class="info-value fs-4 text-primary"><?= number_format($ips, 2); ?></div>
        </div>
    </div>
</div>

<div class="panel-box">
    <div class="head">
        <span><i class="bi bi-bar-chart-fill"></i> Daftar Nilai</span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th class="text-center">SKS</th>
                    <th class="text-center">Nilai Angka</th>
                    <th class="text-center">Nilai Huruf</th>
                    <th class="text-center">Bobot</th>
                    <th class="text-center">Mutu</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($matkul as $m): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= html_escape($m['kode']); ?></td>
                    <td><?= html_escape($m['nama']); ?></td>
                    <td class="text-center"><?= $m['sks']; ?></td>
                    <td class="text-center"><?= $m['angka']; ?></td>
                    <td class="text-center">
                        <span class="badge <?= $m['huruf'] == 'A' ? 'bg-success' : 'bg-primary'; ?>">
                            <?= html_escape($m['huruf']); ?>
                        </span>
                    </td>
                    <td class="text-center"><?= number_format($m['bobot'], 2); ?></td>
                    <td class="text-center"><?= number_format($m['mutu'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-light">
                    <th colspan="3" class="text-end">Jumlah</th>
                    <th class="text-center"><?= $total_sks; ?></th>
                    <th colspan="3"></th>
                    <th class="text-center"><?= number_format($total_mutu, 2); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<a href="<?= site_url('dashboard'); ?>" class="btn btn-primary no-print"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

<?php $this->load->view('mahasiswa/partials/footer'); ?>