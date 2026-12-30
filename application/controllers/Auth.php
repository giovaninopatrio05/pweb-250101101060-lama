<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $user = $this->User_model->get_by_email($this->input->post('email'));

        if ($user && password_verify($this->input->post('password'), $user->user_password)) {
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata(array(
                'user_id'   => $user->user_id,
                'user_name' => $user->user_name,
                'logged_in' => TRUE
            ));
            redirect('dashboard');
        }

        $this->session->set_flashdata('error', 'Email atau password salah.');
        redirect('auth');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}