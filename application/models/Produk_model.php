<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->select('produk.*, kategori.kategori_name')
            ->join('kategori', 'kategori.kategori_id = produk.kategori_id')
            ->order_by('produk_name')
            ->get('produk')->result();
    }

    public function get($id)
    {
        return $this->db->get_where('produk', array('produk_id' => $id))->row();
    }

    public function get_by_kode($kode)
    {
        return $this->db->get_where('produk', array('produk_kode' => $kode))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('produk', $data, array('produk_id' => $id));
    }

    public function delete($id)
    {
        return $this->db->delete('produk', array('produk_id' => $id));
    }
}