<?php $this->load->view('mahasiswa/partials/header'); ?>

<div class="panel-box">
    <div class="head">
        <span><i class="bi bi-calendar3"></i> Jadwal Kuliah Kelas <?= html_escape($mahasiswa['kelas']); ?></span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>
    <div class="p-3 pt-0">
        <span class="info-label">Semester</span>
        <span class="info-value ms-1"><?= html_escape($mahasiswa['semester']); ?></span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Kuliah</th>
                    <th>Ruang</th>
                    <th>Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $j): ?>
                <tr>
                    <td><span class="badge bg-warning text-dark"><?= html_escape($j['hari']); ?></span></td>
                    <td class="text-nowrap"><?= html_escape($j['jam']); ?></td>
                    <td><?= html_escape($j['matkul']); ?></td>
                    <td><?= html_escape($j['ruang']); ?></td>
                    <td><?= html_escape($j['dosen']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<a href="<?= site_url('dashboard'); ?>" class="btn btn-primary no-print"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

<?php $this->load->view('mahasiswa/partials/footer'); ?>