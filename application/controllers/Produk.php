<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    private $folder = './assets/uploads/';

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model(array('Produk_model', 'Kategori_model'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->render('produk/index', array('rows' => $this->Produk_model->get_all()));
    }

    public function tambah()
    {
        $this->form(null);
    }

    public function edit($id = 0)
    {
        $row = $this->Produk_model->get($id);
        if (!$row) {
            show_404();
        }
        $this->form($row);
    }

    public function hapus($id = 0)
    {
        $row = $this->Produk_model->get($id);
        if ($this->input->method() !== 'post' || !$row) {
            show_404();
        }
        $this->Produk_model->delete($id);
        $this->hapus_gambar($row->produk_gambar);
        $this->session->set_flashdata('success', 'Produk dihapus.');
        redirect('produk');
    }

    private function form($row)
    {
        $id = $row ? $row->produk_id : 0;
        $v = $this->form_validation;
        $v->set_rules('kategori_id', 'Kategori', 'required|is_natural_no_zero');
        $v->set_rules('produk_kode', 'Kode', 'trim|required|max_length[10]|callback__kode_unik['.$id.']');
        $v->set_rules('produk_name', 'Nama', 'trim|required|max_length[100]');
        $v->set_rules('produk_harga', 'Harga', 'required|is_natural');
        $v->set_rules('produk_stok', 'Stok', 'required|is_natural');
        $v->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $v->set_message('_kode_unik', 'Kode produk sudah dipakai.');

        $error = '';
        if ($v->run()) {
            $data = array();
            foreach (array('kategori_id', 'produk_kode', 'produk_name', 'produk_harga', 'produk_stok', 'produk_kondisi', 'produk_deskripsi') as $f) {
                $data[$f] = $this->input->post($f);
            }
            $data['produk_status'] = $this->input->post('produk_status') ? 1 : 0;

            if (!empty($_FILES['produk_gambar']['name'])) {
                $this->load->library('upload', array(
                    'upload_path'   => $this->folder,
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                ));
                if ($this->upload->do_upload('produk_gambar')) {
                    $data['produk_gambar'] = $this->upload->data('file_name');
                } else {
                    $error = $this->upload->display_errors('', '');
                }
            }

            if (!$error) {
                if ($row) {
                    $this->Produk_model->update($id, $data);
                    if (isset($data['produk_gambar'])) {
                        $this->hapus_gambar($row->produk_gambar);
                    }
                } else {
                    $this->Produk_model->insert($data);
                }
                $this->session->set_flashdata('success', 'Produk disimpan.');
                redirect('produk');
            }
        }

        $this->render('produk/form', array(
            'row'      => $row,
            'kategori' => $this->Kategori_model->get_all(),
            'error'    => $error
        ));
    }

    public function _kode_unik($kode, $id)
    {
        $found = $this->Produk_model->get_by_kode($kode);
        return !$found || $found->produk_id == $id;
    }

    private function hapus_gambar($file)
    {
        if ($file && is_file($this->folder.$file)) {
            unlink($this->folder.$file);
        }
    }

    private function render($view, $data)
    {
        $data['title'] = 'Produk';
        $this->load->view('layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}