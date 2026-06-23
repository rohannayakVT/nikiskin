<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mailtest extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('email');
    }

    public function send_email() {

        $config = array(
            'protocol' => 'mail',     // use server mail
            'mailtype' => 'text',     // simple text message
            'charset'  => 'utf-8',
            'wordwrap' => TRUE,
            'newline'  => "\r\n"
        );

        $this->email->initialize($config);

        // sender (can be any email from your domain, better if it exists in cPanel)
        $this->email->from('monikabehera417@gmail.com', 'Priyanka');

        // receiver
        $this->email->to('priyankabehera724@gmail.com');

        $this->email->subject('Test Text Mail from cPanel');
        $this->email->message('Hello Priyanka, this is a simple text email sent from my website hosting server.');

        if ($this->email->send()) {
            echo 'Email sent successfully. Check your Gmail inbox.';
        } else {
            echo 'Failed to send email.<br>';
            echo $this->email->print_debugger();
        }
    }
}
