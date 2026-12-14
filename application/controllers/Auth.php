<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login()
    {
        $nim      = $this->input->post('nim', TRUE);
        $password = $this->input->post('password');

        if (empty($nim) || empty($password)) {
            $this->session->set_flashdata('error', 'NIM dan password wajib diisi!');
            redirect('auth');
        }

        $mahasiswa = $this->db
            ->get_where('mahasiswa', array('nim' => $nim))
            ->row();

        if ($mahasiswa && password_verify($password, $mahasiswa->password)) {

            // Mencegah session fixation
            $this->session->sess_regenerate(TRUE);

            $this->session->set_userdata(array(
                'nim'       => $mahasiswa->nim,
                'nama'      => $mahasiswa->nama,
                'status'    => $mahasiswa->status,
                'logged_in' => TRUE
            ));

            redirect('dashboard');

        } else {
            $this->session->set_flashdata('error', 'NIM atau password salah!');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}