<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class user_Model extends \CI_Model {
    public function getByEmail($email){
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function getAllUsers(){
        return $this->db->get('users')->result();
    }

    public function getUserbyID($id){
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function countTotal(){
        return $this->db->count_all('users');
    }

    public function countActive(){
        $this->db->where('Status', 1);
        return $this->db->count_all_results('users');
    }

    public function countInactive(){
        $this->db->where('Status', 0);
        return $this->db->count_all_results('users');
    }

    public function insert($data)
    {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function exists($id)
    {
        $query = $this->db->get_where('users', array('id' => $id));
        return $query->num_rows() > 0;
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }
}
?>