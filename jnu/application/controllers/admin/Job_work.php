<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Job_work extends MY_Controller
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
	    

		$data['title'] = 'Job Work';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/job_work/job_work', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_job_work(){
	    	$records['data'] = $this->db->query("SELECT * FROM job_work")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
			
				$row['title'],
				$row['category'],
				 $row['sub_category'],
			
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_job_work('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/job_work/delete_job_work/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_job_work(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            
	        
	        if($id){
	            $this->db->where('id',$id);
	            $this->db->update('job_work',$formData);
	            $this->session->set_flashdata('success', 'Data has been updated successfully!');
	        } else {
	            $this->db->insert('job_work',$formData);
	            $this->session->set_flashdata('success', 'Data has been added successfully!');
	        }
	        
				redirect(base_url('admin/job_work'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM job_work WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/job_work/job_work_add_edit',$data);
	}
	
	function delete_job_work($id=""){
	    
	    $this->db->delete('job_work', array('id' => $id));
        $this->session->set_flashdata('success', 'Data has been deleted successfully!');
        redirect(base_url('admin/job_work'));
	    
	}
	
	function get_options(){
	    
	    $cat = $this->input->post('cat');
	    if($cat=="Party Name"){
	        
	        echo '<option value="SALE -SUPPLY & TRANSPORTATION">SALE -SUPPLY & TRANSPORTATION</option>
	        <option value="OUR IRON ORE FINES
INTERNATIONAL BUYER">OUR IRON ORE FINES
INTERNATIONAL BUYER</option>
	        
	        ';
	        
	    } 
	    
	}
	
	
    
}