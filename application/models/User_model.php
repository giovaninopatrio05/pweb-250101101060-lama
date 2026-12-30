<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    private $table = 'users';

    public function get_by_email($email)
    {
        return $this->db
            ->get_where($this->table, array('user_email' => $email))
            ->row();
    }
}