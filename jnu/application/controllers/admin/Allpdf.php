<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Allpdf extends MY_Controller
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
	    

		$data['title'] = 'All Pdf';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/allpdf/allpdf', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_allpdf(){
	    	$records['data'] = $this->db->query("SELECT * FROM allpdf ORDER BY created_date DESC")->result_array();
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
				//  $row['sub_category'],
				'<a target="_blank" href="'.base_url('uploads/images/allpdf/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_allpdf('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/allpdf/delete_allpdf/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_allpdf(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/allpdf/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|xlsx';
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
	            $this->db->update('allpdf',$formData);
	            $this->session->set_flashdata('success', 'Pdf has been updated successfully!');
	        } else {
	            $this->db->insert('allpdf',$formData);
	            $this->session->set_flashdata('success', 'Pdf has been added successfully!');
	        }
	        
				redirect(base_url('admin/allpdf'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM allpdf WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/allpdf/allpdf_add_edit',$data);
	}
	
	function delete_allpdf($id=""){
	    
	    $this->db->delete('allpdf', array('id' => $id));
        $this->session->set_flashdata('success', 'Pdf has been deleted successfully!');
        redirect(base_url('admin/allpdf'));
	    
	}
	
	function get_options(){
	    
	    $cat = $this->input->post('cat');
	    if($cat=="Grievance Redressal"){
	        
	        echo '<option value="RTI">RTI</option>
	        <option value="CS Details">CS Details</option>
	        
	        ';
	        
	    } else if($cat=="IPO") {
	        echo '<option value="DRHP">DRHP</option>
	        <option value="Prospectus">Prospectus</option>
	        <option value="Material Contracts and Documents">Material Contracts and Documents</option>
	        
	        
	        ';
	    }
	    
	}
	
	
    
}