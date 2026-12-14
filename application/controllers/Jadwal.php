<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends MY_Controller {

    public function index()
    {
        $data['title'] = 'Jadwal Kuliah';
        $data['aktif'] = 'jadwal';

        $data['mahasiswa'] = array(
            'nim'      => $this->session->userdata('nim'),
            'nama'     => $this->session->userdata('nama'),
            'kelas'    => '24.A1',
            'semester' => 'Ganjil 2026/2027'
        );

        // Data contoh, ubah hari, jam, ruang, dan dosen sesuai jadwal sebenarnya
        $data['jadwal'] = array(
            array('hari' => 'Senin',  'jam' => '08.00 - 10.30', 'matkul' => 'Dasar-Dasar Pengolahan Citra Digital', 'ruang' => 'Lab Komputer 1', 'dosen' => 'Nama Dosen'),
            array('hari' => 'Senin',  'jam' => '13.00 - 15.30', 'matkul' => 'Pemrograman Basis Data',               'ruang' => 'Lab Komputer 2', 'dosen' => 'Nama Dosen'),
            array('hari' => 'Selasa', 'jam' => '08.00 - 10.30', 'matkul' => 'Manajemen Proyek TI',                  'ruang' => 'Ruang 3.2',      'dosen' => 'Nama Dosen'),
            array('hari' => 'Selasa', 'jam' => '10.30 - 12.10', 'matkul' => 'Technopreneur',                        'ruang' => 'Ruang 3.2',      'dosen' => 'Nama Dosen'),
            array('hari' => 'Rabu',   'jam' => '08.00 - 10.30', 'matkul' => 'Statistika',                           'ruang' => 'Ruang 3.4',      'dosen' => 'Nama Dosen'),
            array('hari' => 'Kamis',  'jam' => '10.00 - 12.30', 'matkul' => 'Machine Learning',                     'ruang' => 'Lab Komputer 1', 'dosen' => 'Nama Dosen'),
            array('hari' => 'Jumat',  'jam' => '08.00 - 10.30', 'matkul' => 'Pemrograman Web',                      'ruang' => 'Lab Komputer 2', 'dosen' => 'Nama Dosen')
        );

        $this->load->view('mahasiswa/jadwal', $data);
    }
}