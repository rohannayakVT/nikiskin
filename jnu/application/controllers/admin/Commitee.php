<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Commitee extends MY_Controller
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
		$this->load->view('admin/commitee/commitee', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_commitee(){
	    	$records['data'] = $this->db->query("SELECT * FROM commitee")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				$row['department'],
				$row['page'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_commitee('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/commitee/delete_commitee/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_commitee(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
          
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('commitee',$formData);
	            $this->session->set_flashdata('success', 'Commitee has been updated successfully!');
	        } else {
	            $this->db->insert('commitee',$formData);
	            $this->session->set_flashdata('success', 'Commitee has been added successfully!');
	        }
	        
				redirect(base_url('admin/commitee'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM commitee WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/commitee/commitee_add_edit',$data);
	}
	
	function delete_commitee($id=""){
	    
	    $this->db->delete('commitee', array('id' => $id));
        $this->session->set_flashdata('success', 'Commitee has been deleted successfully!');
        redirect(base_url('admin/commitee'));
	    
	}
	
	
    
}