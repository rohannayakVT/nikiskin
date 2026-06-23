<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration_model extends CI_Model {

    public function insert_registration($data) {
        return $this->db->insert('registrations', $data);
    }

}
