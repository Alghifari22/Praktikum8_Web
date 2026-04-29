<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class user extends \CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_Model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));
    }

    public function dashboard(){
        $data['users'] = $this->user_Model->getAllUsers();
        $data['total'] = $this->user_Model->countTotal();
        $data['active'] = $this->user_Model->countActive();
        $data['inactive'] = $this->user_Model->countInactive();

        $this->load->view('users/dashboard', $data);
    }

    public function index(){
        $data['users'] = $this->user_Model->getAllUsers();

        $this->load->view('users/index', $data);
    }

    public function store(){
        $this->form_validation->set_rules('name', 'Nama', 'required|max_length[255]');
        $this->form_validation->set_rules('email', 'Email', 'required|max_length[255]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('role', 'Peran', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('users');
            return;
        }

        $data = array(
            'Nama' => $this->input->post('name'),
            'Email' => $this->input->post('email'),
            'Password' => $this->input->post('password'),
            'Role' => $this->input->post('role'),
            'Status' => $this->input->post('status'),
        );

        // Handle image upload
        if (!empty($_FILES['fileToUpload']['name'])) {
            $upload_result = $this->_upload_image();
            
            if ($upload_result['status']) {
                $data['Gambar'] = 'posts/' . $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('users');
                return;
            }
        }

        $user = $this->user_Model->insert($data);

        if ($user) {
            $this->session->set_flashdata('success', 'User created successfully!');
            redirect('users');
        } else {
            $this->session->set_flashdata('error', 'Failed to create user');
            redirect('users');
        }
    }

    public function update($id){
        if(!$this->user_Model->exists($id)){
            show_404();
            return;
        }

        $this->form_validation->set_rules('name', 'Name', 'max_length[255]');
        $this->form_validation->set_rules('email', 'Email', 'max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('users');
            return;
        }

        if($this->input->post('name')){
            $data['Nama'] = $this->input->post('name');
        }
        if($this->input->post('email')){
            $data['Email'] = $this->input->post('email');
        }
        if($this->input->post('password')){
            $data['Password'] = $this->input->post('password');
        }
        if($this->input->post('role')){
            $data['Role'] = $this->input->post('role');
        }
        if($this->input->post('status')){
            $data['Status'] = $this->input->post('Status');
        }

        if (!empty($_FILES['fileToUpload']['name'])) {
            // Delete old image
            $old_post = $this->user_Model->getUserbyID($id);
            if ($old_post->Gambar) {
                $old_image_path = './uploads/posts' . $old_post->Gambar;
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }

            // Upload new image
            $upload_result = $this->_upload_image();
            
            if ($upload_result['status']) {
                $data['Gambar'] = 'posts/' . $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('posts/edit/' . $id);
                return;
            }
        }

        $result = $this->user_Model->update($id, $data);
        if($result){
            $this->session->set_flashdata('success', 'User updated successfully!');
            redirect('users');
        }else{
            $this->session->set_flashdata('error', 'Failed to update user');
            redirect('users');
        }
    }

    public function delete($id){
        $user = $this->user_Model->getUserbyID($id);
        if(!$user){
            $this->session->set_flashdata('error', 'User not found!');
            redirect('users');
            return;
        }

        if ($user->Gambar) {
            $image_path = './uploads/posts' . $user->Gambar;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        $result = $this->user_Model->delete($id);
        if($result){
            $this->session->set_flashdata('success', 'User deleted successfully!');
            redirect('users');
        }else{
            $this->session->set_flashdata('error', 'Failed to delete user!');
            redirect('users');                
        }
    }

    private function _upload_image()
    {
        $upload_path = './uploads/posts/';
        
        // Create directory if not exists
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        // Sanitize filename
        $original_name = $_FILES['fileToUpload']['name'];
        $sanitized_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name = time() . '_' . $sanitized_name;

        $config['upload_path']      = $upload_path;
        $config['allowed_types']    = 'jpg|jpeg|png';
        $config['max_size']         = 2048; // 2MB
        $config['file_name']        = $file_name;
        $config['overwrite']        = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('fileToUpload')) {
            $upload_data = $this->upload->data();
            return array(
                'status' => TRUE,
                'file_name' => $upload_data['file_name']
            );
        } else {
            return array(
                'status' => FALSE,
                'error' => $this->upload->display_errors('', '')
            );
        }
    }
}
?>