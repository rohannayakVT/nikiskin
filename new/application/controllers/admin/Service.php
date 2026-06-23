<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Service extends MY_Controller
{
    function __construct(){

        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    
    #Events Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'Events';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/service/service', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_service(){
	    	$records['data'] = $this->db->query("SELECT * FROM service ORDER BY created_date DESC")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				
			  $row['title'],
                $row['content'],
                $row['price'],

				'<img width="150"  src="'.base_url('uploads/images/service/'.$row['photo']).'">',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_service('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/service/delete_service/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_service(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/service/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
            // $config['file_name'] = $_FILES['document']['name'];
            // $config['max_size'] = '1000'; 
            // $config['max_width'] = '2000'; 
            // $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $uploadData = $this->upload->data();
                $formData['photo'] = $uploadData['file_name'];
            } else {
                // echo $this->upload->display_errors();
                // echo 'error';die;
            }
            }
	        
	        if($id){
	            $this->db->where('id',$id);
	            $this->db->update('service',$formData);
	            $this->session->set_flashdata('success', 'Product has been updated successfully!');
	        } else {
	            $this->db->insert('service',$formData);
	            $this->session->set_flashdata('success', 'Product has been added successfully!');
	        }
	        
				redirect(base_url('admin/service'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM service WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/service/service_add_edit',$data);
	}
	
	function delete_service($id=""){
	    
	    $this->db->delete('service', array('id' => $id));
        $this->session->set_flashdata('success', 'Product has been deleted successfully!');
        redirect(base_url('admin/service'));
	    
	}
	
	
	
	
	
    
}