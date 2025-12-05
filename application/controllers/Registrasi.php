<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Registrasi extends CI_Controller
{
    public function index()
    {
        $this->load->view('registrasi/v_registrasi');
    }
    public function register()
    {
        $nama_lengkap = $this->input->post('nama_lengkap');
        $password = $this->input->post('password');
        $alamat = $this->input->post('alamat');
        $no_telp = $this->input->post('no_telp');
        $email = $this->input->post('email');
        $data = array(
            'nama_lengkap' => $nama_lengkap,
            'password' => $password,
            'alamat' => $alamat,
            'no_telp' => $no_telp,
            'email' => $email,
        );
        $this->db->insert('tbl_registrasi', $data);
        $req = array(
            'username' => $nama_lengkap,
            'password' => md5($password),
            'hak_akses' => 'user'
        );
        $this->db->insert('tbl_user', $req);
        redirect('login');
    }
    public function table()
    {
        $data['regis'] = $this->db->query("SELECT * FROM tbl_registrasi")->result();
        $this->load->view('admin/v_header');
        $this->load->view('registrasi/v_regis', $data);
        $this->load->view('admin/v_footer');
    }
    public function hasilCari()
    {
        $hasil_cari = $this->input->post('hasil_cari');
        $data['hasil_cari'] = $this->db->query("SELECT * FROM tbl_registrasi WHERE nama_lengkap LIKE '%$hasil_cari%' OR alamat LIKE '%$hasil_cari%' OR no_telp LIKE '%$hasil_cari%' OR email LIKE '%$hasil_cari%'")->result();
        $this->load->view('admin/v_header');
        $this->load->view('registrasi/v_hasil_cari', $data);
        $this->load->view('admin/v_footer');
    }
    public function frmRegistrasi()
    {
        $data['judul'] = 'Form Registrasi';
        $this->load->view('admin/v_header');
        $this->load->view('registrasi/v_frm_regis', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanRegis()
    {
        $nama_lengkap = $this->input->post('nama_lengkap');
        $password = md5($this->input->post('password'));
        $alamat = $this->input->post('alamat');
        $no_telp = $this->input->post('no_telp');
        $email = $this->input->post('nama_lengkap');
        $insert_data = array(
            'nama_lengkap' => $nama_lengkap,
            'password' => $password,
            'alamat' => $alamat,
            'no_telp' => $no_telp,
            'email' => $email,
        );
        $this->db->insert('tbl_registrasi', $insert_data);
        $req = array(
            'username' => $nama_lengkap,
            'password' => md5($password),
            'hak_akses' => 'user'
        );
        $this->db->insert('tbl_user', $req);
        redirect('registrasi/table');
    }
    public function hapusRegistrasi($id_registrasi)
    {
        $this->db->query("DELETE FROM tbl_registrasi WHERE id_registrasi = '$id_registrasi'");
        redirect('registrasi/table');
    }
    public function ubahFrmRegistrasi($id_registrasi)
    {
        $data['registrasi'] = $this->db->query("SELECT * FROM tbl_registrasi WHERE id_registrasi = '$id_registrasi'")->row();
        $this->load->view('admin/v_header');
        $this->load->view('registrasi/v_frm_ubah_regis', $data);
        $this->load->view('admin/v_footer');
    }
    public function simpanFrmUbah()
    {
        $id_registrasi = $this->input->post('id_registrasi');
        $nama_lengkap = $this->input->post('nama_lengkap');
        $password = $this->input->post('password');
        $alamat = $this->input->post('alamat');
        $no_telp = $this->input->post('no_telp');
        $email = $this->input->post('email');
        $updata_data = array(
            'id_registrasi' => $id_registrasi,
            'nama_lengkap' => $nama_lengkap,
            'password' => $password,
            'alamat' => $alamat,
            'no_telp' => $no_telp,
            'email' => $email,
        );
        $this->db->where('id_registrasi', $id_registrasi)->update('tbl_registrasi', $updata_data);
        redirect('registrasi/table');
    }
}
