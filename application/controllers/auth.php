<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class auth extends \CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_Model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));
    }

    public function index(){
        if($this->session->userdata('user_id')){
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login(){
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if($this->form_validation->run() == FALSE){
            $this->load->view('auth/login');
        }else{
            $email = $this->input->post('email');
            $pass = $this->input->post('password');

            $user = $this->user_Model->getByEmail($email);

            if($user){
                if($pass == $user->Password){
                    $data = [
                        'user_id' => $user->id,
                        'nama' => $user->Nama,
                        'email' => $user->Email,
                        'role' => $user->Role,
                        'logged_id' => TRUE
                    ];
                    $this->session->set_userdata($data);
                    redirect('dashboard');
                }else{
                    $this->session->set_flashdata('error', 'Password Salah!');
                    redirect('auth');
                }
            }else{
                $this->session->set_flashdata('error', 'Email tidak ditemukan!');
                redirect('auth');
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
?>