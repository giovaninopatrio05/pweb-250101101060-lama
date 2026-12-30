<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Kategori_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->render('kategori/index', array('rows' => $this->Kategori_model->get_all()));
    }

    public function tambah()
    {
        $this->form(null);
    }

    public function edit($id = 0)
    {
        $row = $this->Kategori_model->get($id);
        if (!$row) {
            show_404();
        }
        $this->form($row);
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        if ($this->Kategori_model->is_used($id)) {
            $this->session->set_flashdata('error', 'Kategori masih dipakai produk.');
        } else {
            $this->Kategori_model->delete($id);
            $this->session->set_flashdata('success', 'Kategori dihapus.');
        }
        redirect('kategori');
    }

    private function form($row)
    {
        $id = $row ? $row->kategori_id : 0;

        $this->form_validation->set_rules('kategori_name', 'Nama kategori', 'trim|required|max_length[50]|callback__nama_unik['.$id.']');
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]');
        $this->form_validation->set_message('_nama_unik', 'Nama kategori sudah ada.');

        if ($this->form_validation->run() === FALSE) {
            $this->render('kategori/form', array('row' => $row));
            return;
        }

        $data = array(
            'kategori_name'       => $this->input->post('kategori_name'),
            'kategori_keterangan' => $this->input->post('kategori_keterangan')
        );

        if ($row) {
            $this->Kategori_model->update($id, $data);
        } else {
            $this->Kategori_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Kategori disimpan.');
        redirect('kategori');
    }

    public function _nama_unik($name, $id)
    {
        $found = $this->Kategori_model->get_by_name($name);
        return !$found || $found->kategori_id == $id;
    }

    private function render($view, $data)
    {
        $data['title'] = 'Kategori';
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}