<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function index()
    {
        $this->load->view('welcome_message');
    }
    public function table()
    {
        $data['user'] = $this->db->query("SELECT * FROM tbl_user")->result();
        $this->load->view('admin/v_header');
        $this->load->view('user/v_user', $data);
        $this->load->view('admin/v_footer');
    }
}
