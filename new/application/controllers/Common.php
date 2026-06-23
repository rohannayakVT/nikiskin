<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common extends CI_Controller {

	public function change_language()
	{
	    $language = $_POST['language'];
	    $this->session->set_userdata('language', $language);
		
	}
	
	
    
}
