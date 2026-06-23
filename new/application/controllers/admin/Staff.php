<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends MY_Controller
{
    function __construct(){

        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    
    #Activity Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'Results';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/staff/staff', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_staff(){
	    	$records['data'] = $this->db->query("SELECT * FROM staff")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['designation'],
                $row['qualification'],
				$row['professional'],
                $row['subject'],

				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_staff('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/staff/delete_staff/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_staff(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
          
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('staff',$formData);
	            $this->session->set_flashdata('success', 'staff has been updated successfully!');
	        } else {
	            $this->db->insert('staff',$formData);
	            $this->session->set_flashdata('success', 'staff has been added successfully!');
	        }
	        
				redirect(base_url('admin/staff'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM staff WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/staff/staff_add_edit',$data);
	}
	
	function delete_staff($id=""){
	    
	    $this->db->delete('staff', array('id' => $id));
        $this->session->set_flashdata('success', 'staff has been deleted successfully!');
        redirect(base_url('admin/staff'));
	    
	}
	
	
    
}