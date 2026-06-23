<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Rti extends MY_Controller
{
    function __construct(){

        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    
    #RTI Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'RTI';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/rti/rti', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_rti(){
	    	$records['data'] = $this->db->query("SELECT * FROM rti")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				'<a target="_blank" href="'.base_url('uploads/images/rti/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_rti('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/rti/delete_rti/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_rti(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/rti/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
            // $config['file_name'] = $_FILES['document']['name'];
            // $config['max_size'] = '1000'; 
            // $config['max_width'] = '2000'; 
            // $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('document')) {
                $uploadData = $this->upload->data();
                $formData['document'] = $uploadData['file_name'];
            } else {
                // echo $this->upload->display_errors();
                // echo 'error';die;
            }
            }
	        
	        if($id){
	            $this->db->where('id',$id);
	            $this->db->update('rti',$formData);
	            $this->session->set_flashdata('success', 'rti has been updated successfully!');
	        } else {
	            $this->db->insert('rti',$formData);
	            $this->session->set_flashdata('success', 'rti has been added successfully!');
	        }
	        
				redirect(base_url('admin/rti'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM rti WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/rti/rti_add_edit',$data);
	}
	
	function delete_rti($id=""){
	    
	    $this->db->delete('rti', array('id' => $id));
        $this->session->set_flashdata('success', 'rti has been deleted successfully!');
        redirect(base_url('admin/rti'));
	    
	}
	
	
	
	
    
}