<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function index()
    {

        $data['produk'] = $this->db->query("SELECT tbl_produk.*,tbl_kategori.nama_kategori FROM tbl_produk INNER JOIN tbl_kategori ON tbl_produk.id_kategori = tbl_kategori.id_kategori")->result();
        $this->load->view('admin/v_header');
        $this->load->view('produk/v_produk', $data);
        $this->load->view('admin/v_footer');
    }
    public function frmProduk()
    {
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
        $this->load->view('admin/v_header');
        $this->load->view('produk/v_frm_produk', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanProduk()
    {
        $id_kategori = $this->input->post('id_kategori');
        $nama_produk = $this->input->post('nama_produk');
        $id_user = $this->session->userdata('id_user');
        $stock_produk = $this->input->post('stock_produk');
        $harga_satuan = $this->input->post('harga_satuan');
        $config['upload_path'] = './dokumen';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $config['encrypt_name'] = FALSE;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('gambar')) {
            $error = array('error' => $this->upload->display_errors());
            if ($error) $message = $this->session->set_flashdata('pesan', 'Error');
            redirect('produk');
        } else {
            $data = array(
                'id_user' => $id_user,
                'id_kategori' => $id_kategori,
                'nama_produk' => $nama_produk,
                'stock_produk' => $stock_produk,
                'harga_satuan' => $harga_satuan,
                'foto' => $this->upload->data('file_name')
            );
            $this->db->insert('tbl_produk', $data);
        }
        if ($error) $message = $this->session->set_flashdata('pesan', 'Berhasil simpan data');
        redirect('produk');
    }
    public function hapusProduk($id_produk)
    {
        $this->db->query("DELETE FROM tbl_produk WHERE id_produk = '$id_produk'");
        redirect('produk');
    }
    public function ubahFrmProduk($id_produk)
    {
        $data['produk'] = $this->db->query("SELECT tbl_produk.*,tbl_kategori.id_kategori,tbl_kategori.nama_kategori FROM tbl_produk INNER JOIN tbl_kategori ON tbl_produk.id_kategori = tbl_kategori.id_kategori WHERE id_produk = '$id_produk'")->row();
        $data['kategori'] = $this->db->query("SELECT * FROM tbl_kategori")->result();
        $this->load->view('admin/v_header');
        $this->load->view('produk/v_frm_ubah_produk', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanFrmUbahProduk()
    {
        $id_produk = $this->input->post('id_produk');
        $id_kategori = $this->input->post('id_kategori');
        $nama_produk = $this->input->post('nama_produk');
        $stock_produk = $this->input->post('stock_produk');
        $harga_satuan = $this->input->post('harga_satuan');
        $config['upload_path'] = './dokumen';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $config['encrypt_name'] = FALSE;
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('gambar')) {
            $error = array('error' => $this->upload->display_errors());
            if ($error) $message = $this->session->set_flashdata('pesan', 'Error');
            redirect('produk');
        } else {
            $data = array(
                'id_produk' => $id_produk,
                'nama_produk' => $nama_produk,
                'stock_produk' => $stock_produk,
                'harga_satuan' => $harga_satuan,
                'foto' => $this->upload->data('file_name')
            );
            $succes = $this->db->where('id_produk', $id_produk)->update('tbl_produk', $data);
        }
        if ($succes) $message = $this->session->set_flashdata('pesan', 'Berhasil ubah data');
        redirect('produk');
    }
    public function hasilCari()
    {
        $hasil_cari = $this->input->post('hasil_cari');
        $data['hasil_cari'] = $this->db->query("SELECT tbl_produk.*,tbl_kategori.nama_kategori FROM tbl_produk INNER JOIN tbl_kategori ON tbl_produk.id_kategori = tbl_kategori.id_kategori WHERE tbl_produk.nama_produk LIKE '%$hasil_cari%' OR tbl_produk.stock_produk LIKE '%$hasil_cari%' OR tbl_produk.harga_satuan LIKE '%$hasil_cari%' OR tbl_kategori.nama_kategori LIKE '%$hasil_cari%'")->result();
        $this->load->view('admin/v_header');
        $this->load->view('produk/v_hasil', $data);
        $this->load->view('admin/v_footer');
    }
}
