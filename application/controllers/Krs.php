<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Krs extends MY_Controller {

    public function index()
    {
        $data['title'] = 'Kartu Rencana Studi';
        $data['aktif'] = 'krs';

        $data['mahasiswa'] = array(
            'nim'      => $this->session->userdata('nim'),
            'nama'     => $this->session->userdata('nama'),
            'prodi'    => 'Teknik Informatika',
            'kelas'    => '24.A1',
            'semester' => 'Ganjil 2026/2027',
            'status'   => 'Disetujui'
        );

        // Data contoh, ubah sesuai KRS yang sebenarnya
        $data['matkul'] = array(
            array('kode' => 'IF501', 'nama' => 'Dasar-Dasar Pengolahan Citra Digital', 'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF502', 'nama' => 'Pemrograman Basis Data',               'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF503', 'nama' => 'Manajemen Proyek TI',                  'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF504', 'nama' => 'Technopreneur',                        'sks' => 2, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF505', 'nama' => 'Statistika',                           'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF506', 'nama' => 'Machine Learning',                     'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen'),
            array('kode' => 'IF507', 'nama' => 'Pemrograman Web',                      'sks' => 3, 'kelas' => '24.A1', 'dosen' => 'Nama Dosen')
        );

        $data['total_sks'] = array_sum(array_column($data['matkul'], 'sks'));

        $this->load->view('mahasiswa/krs', $data);
    }
}