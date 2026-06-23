<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    #Feedback Add/Edit/View/Delete
    //-----------------------------------------------------		
	function feedback($type=''){
	    

		$data['title'] = 'Feedback';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/alumni/feedback', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	function datatable_json_feedback(){
	    	$records['data'] = $this->db->query("SELECT * FROM alumni_feedback ORDER BY created_date")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['father_name'],
				$row['dob'],
				$row['year_passing'],
				$row['department'],
				$row['contact'],
				$row['email'],
				$row['designation'],
				

				'
				<a title="View" class="view btn btn-sm btn-info" onclick="view_feedback('.$row['id'].')"> <i class="fa fa-eye"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/alumni/delete_feedback/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	function view_feedback(){
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM alumni_feedback WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/alumni/view_feedback',$data);
	}
	
	function delete_feedback($id=""){
	    
	    $this->db->delete('alumni_feedback', array('id' => $id));
        $this->session->set_flashdata('success', 'Alumni has been deleted successfully!');
        redirect(base_url('admin/alumni/feedback'));
	    
	}
	
	#donation Add/Edit/View/Delete
    //-----------------------------------------------------		
	function donation($type=''){
	    

		$data['title'] = 'donation';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/alumni/donation', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	function datatable_json_donation(){
	    	$records['data'] = $this->db->query("SELECT * FROM alumni ORDER BY created_date")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['fname'].' '.$row['lname'],
				$row['department'],
				$row['position'],
				$row['dob'],
				$row['course'],
				$row['passing'],
				$row['email'],
				$row['phone'],
				$row['donation'],
				$row['pay_mode'],
				$row['message'],
				

				'
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/alumni/delete_donation/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	function delete_donation($id=""){
	    
	    $this->db->delete('alumni', array('id' => $id));
        $this->session->set_flashdata('success', 'Doantion has been deleted successfully!');
        redirect(base_url('admin/alumni/donation'));
	    
	}
    
}