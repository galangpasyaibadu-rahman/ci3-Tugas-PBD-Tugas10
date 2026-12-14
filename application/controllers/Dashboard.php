<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function index()
    {
        $data['title'] = 'Dashboard Mahasiswa';

        $data['mahasiswa'] = array(
            'nim'      => $this->session->userdata('nim'),
            'nama'     => $this->session->userdata('nama'),
            'status'   => $this->session->userdata('status'),
            'prodi'    => 'Teknik Informatika',
            'fakultas' => 'Sains dan Teknologi',
            'kelas'    => '24.A1',
            'semester' => 'Semester Ganjil 2026/2027'
        );

        // Data contoh, silakan ubah sesuai kebutuhan
        $data['ringkasan'] = array(
            'mk'   => 8,
            'sks'  => 22,
            'ips'  => '3.65',
            'ipk'  => '3.58'
        );

        // Data grafik IPS per semester (contoh)
        $data['grafik_label'] = array('Smt 1', 'Smt 2', 'Smt 3');
        $data['grafik_nilai'] = array(3.45, 3.60, 3.65);

        $this->load->view('mahasiswa/dashboard', $data);
    }
}