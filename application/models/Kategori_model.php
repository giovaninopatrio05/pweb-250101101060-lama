<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->order_by('kategori_name')->get('kategori')->result();
    }

    public function get($id)
    {
        return $this->db->get_where('kategori', array('kategori_id' => $id))->row();
    }

    public function get_by_name($name)
    {
        return $this->db->get_where('kategori', array('kategori_name' => $name))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('kategori', $data, array('kategori_id' => $id));
    }

    public function delete($id)
    {
        return $this->db->delete('kategori', array('kategori_id' => $id));
    }

    public function is_used($id)
    {
        return $this->db->where('kategori_id', $id)->count_all_results('produk') > 0;
    }
}