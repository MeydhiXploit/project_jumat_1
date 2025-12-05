<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Publik extends CI_Controller
{
    public function index()
    {
        $data['produk'] = $this->db->query("SELECT * FROM tbl_produk")->result();
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
        $this->load->view('welcome_message', $data);
    }
}
