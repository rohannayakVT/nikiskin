<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registered extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    	#registered Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'registered';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/registered/registered', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_registered(){
	    	$records['data'] = $this->db->query("SELECT * FROM registered")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['email'],
				
				$row['subject'],
				$row['message'],
				'<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/registered/delete_registered/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	

	
	function delete_registered($id=""){
	    
	    $this->db->delete('registered', array('id' => $id));
        $this->session->set_flashdata('success', 'Message has been deleted successfully!');
        redirect(base_url('admin/registered'));
	    
	}
	
    
    
}
?>