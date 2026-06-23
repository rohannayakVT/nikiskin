<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher_feedback extends MY_Controller {
    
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
		$this->load->view('admin/teacher_feedback/teacher_feedback', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	function datatable_json_teacher_feedback(){
	    	$records['data'] = $this->db->query("SELECT * FROM teacher_feedback ORDER BY id")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    
		
			$data[]= array(
				++$i,
		$studentlink =				
				
				$row['name'],
				$row['department'],
				
				$row['teacher_code'],
				
				$row['academic_year'],
				

				'
				<a title="View" class="view btn btn-sm btn-info" onclick="view_teacher_feedback('.$row['id'].')"> <i class="fa fa-eye"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/teacher_feedback/delete_teacher_feedback/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	function view_teacher_feedback(){
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM teacher_feedback WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/teacher_feedback/view_teacher_feedback',$data);
	}
	
	function delete_teacher_feedback($id=""){
	    
	    $this->db->delete('teacher_feedback', array('id' => $id));
        $this->session->set_flashdata('success', 'Teacher Feedback has been deleted successfully!');
        redirect(base_url('admin/teacher_feedback'));
	    
	}
	
	 
	
    
}