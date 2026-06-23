<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    
	
	#Feedback Add/Edit/View/Delete
    //-----------------------------------------------------		
	function index($type=''){
	    

		$data['title'] = 'Feedback';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/feedback/feedback', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	function datatable_json_feedback(){
	    	$records['data'] = $this->db->query("SELECT * FROM feedback ORDER BY created_date")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['fname'],
				$row['lname'],
				$row['phone'],
				$row['email'],
				$row['feedback'],
				

				'
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/feedback/delete_feedback/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	function delete_feedback($id=""){
	    
	    $this->db->delete('feedback', array('id' => $id));
        $this->session->set_flashdata('success', 'Alumni Feedback has been deleted successfully!');
        redirect(base_url('admin/feedback'));
	    
	}
    
}