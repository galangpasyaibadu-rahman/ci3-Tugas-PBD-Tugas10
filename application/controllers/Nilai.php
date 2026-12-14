<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends MY_Controller {

    public function index()
    {
        $data['title'] = 'Nilai Semester';
        $data['aktif'] = 'nilai';

        $data['mahasiswa'] = array(
            'nim'      => $this->session->userdata('nim'),
            'nama'     => $this->session->userdata('nama'),
            'semester' => 'Ganjil 2026/2027'
        );

        // Konversi huruf ke bobot
        $skala = array('A' => 4.00, 'B+' => 3.50, 'B' => 3.00, 'C+' => 2.50, 'C' => 2.00, 'D' => 1.00, 'E' => 0.00);

        // Data contoh, ubah sesuai nilai yang sebenarnya
        $matkul = array(
            array('kode' => 'IF501', 'nama' => 'Dasar-Dasar Pengolahan Citra Digital', 'sks' => 3, 'angka' => 92, 'huruf' => 'A'),
            array('kode' => 'IF502', 'nama' => 'Pemrograman Basis Data',               'sks' => 3, 'angka' => 90, 'huruf' => 'A'),
            array('kode' => 'IF503', 'nama' => 'Manajemen Proyek TI',                  'sks' => 3, 'angka' => 82, 'huruf' => 'B+'),
            array('kode' => 'IF504', 'nama' => 'Technopreneur',                        'sks' => 2, 'angka' => 88, 'huruf' => 'A'),
            array('kode' => 'IF505', 'nama' => 'Statistika',                           'sks' => 3, 'angka' => 80, 'huruf' => 'B+'),
            array('kode' => 'IF506', 'nama' => 'Machine Learning',                     'sks' => 3, 'angka' => 78, 'huruf' => 'B+'),
            array('kode' => 'IF507', 'nama' => 'Pemrograman Web',                      'sks' => 3, 'angka' => 91, 'huruf' => 'A')
        );

        $total_sks  = 0;
        $total_mutu = 0;

        foreach ($matkul as $i => $m) {
            $bobot = $skala[$m['huruf']];
            $matkul[$i]['bobot'] = $bobot;
            $matkul[$i]['mutu']  = $bobot * $m['sks'];

            $total_sks  += $m['sks'];
            $total_mutu += $matkul[$i]['mutu'];
        }

        $data['matkul']     = $matkul;
        $data['total_sks']  = $total_sks;
        $data['total_mutu'] = $total_mutu;
        $data['ips']        = $total_sks > 0 ? round($total_mutu / $total_sks, 2) : 0;

        $this->load->view('mahasiswa/nilai', $data);
    }
}