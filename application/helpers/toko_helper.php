<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function val_message_id()
{
    return array(
        'required'              => '{field} wajib diisi.',
        'min_length'            => '{field} minimal {param} karakter.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'is_unique'             => '{field} sudah dipakai.',
        'valid_email'           => '{field} tidak valid.',
        'integer'               => '{field} harus bilangan bulat.',
        'in_list'               => 'Pilihan {field} tidak valid.',
        'alpha_numeric'         => '{field} hanya boleh huruf dan angka.',
        'greater_than'          => '{field} harus lebih dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.'
    );
}

function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

function gambar_url($file = NULL)
{
    if ($file && is_file(FCPATH.'assets/img/produk/'.$file)) {
        return base_url('assets/img/produk/'.$file);
    }
    return base_url('assets/img/default.png');
}