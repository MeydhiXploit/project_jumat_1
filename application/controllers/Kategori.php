<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function index()
    {
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
        $this->load->view('admin/v_header');
        $this->load->view('kategori/v_index', $data);
        $this->load->view('admin/v_footer');
    }
    public function frmKategori()
    {
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
        $this->load->view('admin/v_header');
        $this->load->view('kategori/v_frm_kategori', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanFrmKategori()
    {
        $nama_kategori = $this->input->post('nama_kategori');
        $id_user = $this->session->userdata('id_user');
        $config['upload_path'] = './dokumen';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $config['encrypt_name'] = FALSE;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('gambar')) {
            $error = array('error' => $this->upload->display_errors());
            if ($error) $message = $this->session->set_flashdata('pesan', 'Error');
            redirect('kategori');
        } else {
            $data = array(
                'id_user' => $id_user,
                'nama_kategori' => $nama_kategori,
                'foto' => $this->upload->data('file_name')
            );
            $succes = $this->db->insert('tbl_kategori', $data);
        }
        if ($succes) $message = $this->session->set_flashdata('pesan', 'Berhasil simpan data');
        redirect('kategori');
    }
    public function hapusKategori($id_kategori)
    {
        $this->db->query("DELETE FROM tbl_kategori WHERE id_kategori = '$id_kategori'");
        redirect('kategori');
    }
    public function ubahFrmKategori($id_kategori)
    {
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori WHERE id_kategori = '$id_kategori'")->row();
        $this->load->view('admin/v_header');
        $this->load->view('kategori/v_frm_ubah_kategori', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanFrmUbahKategori()
    {
        $id_kategori = $this->input->post('id_kategori');
        $nama_kategori = $this->input->post('nama_kategori');
        $config['upload_path'] = './dokumen';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $config['encrypt_name'] = FALSE;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('gambar')) {
            $error = array('error' => $this->upload->display_errors());
            if ($error) $message = $this->session->set_flashdata('pesan', 'error');
            redirect('kategori');
        } else {
            $data = array(
                'id_kategori' => $id_kategori,
                'nama_kategori' => $nama_kategori,
                'foto' => $this->upload->data('file_name')
            );
            $succes = $this->db->where('id_kategori', $id_kategori)->update('tbl_kategori', $data);
        }
        if ($error) $message = $this->session->set_flashdata('pesan', 'Berhasil ubah data');
        redirect('kategori');
    }
    public function hasilCari()
    {
        $hasil_cari = $this->input->post('hasil_cari');
        $data['hasil_cari'] = $this->db->query("SELECT * FROM tbl_kategori WHERE nama_kategori LIKE '%$hasil_cari%'")->result();
        $this->load->view('admin/v_header');
        $this->load->view('kategori/v_hasil_kategori', $data);
        $this->load->view('admin/v_footer');
    }
}
