<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Naac extends MY_Controller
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
	    

		$data['title'] = 'NAAC';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/naac/naac', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_naac(){
	    	$records['data'] = $this->db->query("SELECT * FROM naac")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				$row['category'],
				$row['sub_category'],
				'<a target="_blank" href="'.base_url('uploads/images/naac/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_naac('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/naac/delete_naac/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_naac(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/naac/';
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
	            $this->db->update('naac',$formData);
	            $this->session->set_flashdata('success', 'NAAC has been updated successfully!');
	        } else {
	            $this->db->insert('naac',$formData);
	            $this->session->set_flashdata('success', 'NAAC has been added successfully!');
	        }
	        
				redirect(base_url('admin/naac'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM naac WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/naac/naac_add_edit',$data);
	}
	
	function delete_naac($id=""){
	    
	    $this->db->delete('naac', array('id' => $id));
        $this->session->set_flashdata('success', 'Result has been deleted successfully!');
        redirect(base_url('admin/naac'));
	    
	}
	
	function get_options(){
	    
	    $cat = $this->input->post('cat');
	    if($cat=="IQAC"){
	        
	        echo '<option value="IQAC Minutes">IQAC Minutes</option><option value="IQAC Action Taken Report">IQAC Action Taken Report</option>';
	        
	    } else if($cat=="SSR") {
	        echo '<option value="Criteria-1">Criteria-1</option>
	        <option value="Criteria-2">Criteria-2</option>
	        <option value="Criteria-3">Criteria-3</option>
	        <option value="Criteria-4">Criteria-4</option>
	        <option value="Criteria-5">Criteria-5</option>
	        <option value="Criteria-6">Criteria-6</option>
	        <option value="Criteria-7">Criteria-7</option>
	        <option value="Extended Profile">Extended Profile</option>
	        ';
	    }else if($cat=="Feedback") {
	        echo '<option value="STUDENTS">STUDENTS</option>
	        <option value="Teacher">Teacher</option>
	        <option value="Parents">Parents</option>
	        <option value="Alumni">Alumni</option>
	        <option value="Employers">Employers</option>
	        
	        ';
	    }
	    
	}
	
	
    
}