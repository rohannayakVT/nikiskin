<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Academics extends MY_Controller
{
    function __construct(){

        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
    
    
    #Faculty Add/Edit/View/Delete
    //-----------------------------------------------------		
	function faculty($type=''){
	    

		$data['title'] = 'Faculty List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/faculty/faculty_list', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_faculty(){
	    	$records['data'] = $this->db->query("SELECT * FROM faculty")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    if($row['document']){
		     $doc = '<a target="_blank" href="'.base_url('uploads/images/faculty/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>';
		    } else {
		        $doc = 'NA';
		    }
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['name'],
				$row['type'],
				$row['designation'],
				$row['department'],
				$row['subject'],
				'<img src="'.base_url('uploads/images/faculty/'.$row['photo']).'" width="100" >',
				$doc,
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_faculty('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_faculty/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_faculty(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
	        if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/faculty/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['photo']['name'];
            $config['max_size'] = '1000'; 
            $config['max_width'] = '2000'; 
            $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $uploadData = $this->upload->data();
                $formData['photo'] = $uploadData['file_name'];
            } else {
                $Photo = '';
            }
            }
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/faculty/';
            $config['allowed_types'] = '*';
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
                $Photo = '';
            }
            }
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('faculty',$formData);
	            $this->session->set_flashdata('success', 'Faculty has been updated successfully!');
	        } else {
	            $this->db->insert('faculty',$formData);
	            $this->session->set_flashdata('success', 'Faculty has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/faculty'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM faculty WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/faculty/faculty_add_edit',$data);
	}
	
	function delete_faculty($id=""){
	    
	    $this->db->delete('faculty', array('id' => $id));
        $this->session->set_flashdata('success', 'Faculty has been deleted successfully!');
        redirect(base_url('admin/academics/faculty'));
	    
	}
	
	
	#governing_body Add/Edit/View/Delete
    //-----------------------------------------------------		
	function governing_body($type=''){
	    

		$data['title'] = 'Faculty List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/governing_body/governing_body', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_governing_body(){
	    	$records['data'] = $this->db->query("SELECT * FROM governing_body")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    if($row['document']){
		     $doc = '<a target="_blank" href="'.base_url('uploads/images/governing_body/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>';
		    } else {
		        $doc = 'NA';
		    }
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['name'],
				
				$row['designation'],
				
				'<img src="'.base_url('uploads/images/governing_body/'.$row['photo']).'" width="100" >',
				$doc,
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_governing_body('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_governing_body/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_governing_body(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
	        if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/governing_body/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['photo']['name'];
            $config['max_size'] = '1000'; 
            $config['max_width'] = '2000'; 
            $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $uploadData = $this->upload->data();
                $formData['photo'] = $uploadData['file_name'];
            } else {
                $Photo = '';
            }
            }
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/governing_body/';
            $config['allowed_types'] = '*';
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
                $Photo = '';
            }
            }
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('governing_body',$formData);
	            $this->session->set_flashdata('success', 'governing_body has been updated successfully!');
	        } else {
	            $this->db->insert('governing_body',$formData);
	            $this->session->set_flashdata('success', 'governing_body has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/governing_body'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM governing_body WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/governing_body/governing_body_add_edit',$data);
	}
	
	function delete_governing_body($id=""){
	    
	    $this->db->delete('governing_body', array('id' => $id));
        $this->session->set_flashdata('success', 'governing_body has been deleted successfully!');
        redirect(base_url('admin/academics/governing_body'));
	    
	}
	
	
	#Study Materials Add/Edit/View/Delete
    //-----------------------------------------------------	
    function study_materials($type=''){
	    

		$data['title'] = 'Faculty List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/study_materials/study_materials', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_material(){
	    	$records['data'] = $this->db->query("SELECT * FROM study_materials")->result_array();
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
				$row['subject'],
				'<a target="_blank" href="'.base_url('uploads/images/study_materials/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_material('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_material/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_material(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/study_materials/';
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
	            $this->db->update('study_materials',$formData);
	            $this->session->set_flashdata('success', 'Material has been updated successfully!');
	        } else {
	            $this->db->insert('study_materials',$formData);
	            $this->session->set_flashdata('success', 'Material has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/study_materials'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM study_materials WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/study_materials/material_add_edit',$data);
	}
	
	function delete_material($id=""){
	    
	    $this->db->delete('study_materials', array('id' => $id));
        $this->session->set_flashdata('success', 'Material has been deleted successfully!');
        redirect(base_url('admin/academics/study_materials'));
	    
	}
	
	#Syllabus Add/Edit/View/Delete
    //-----------------------------------------------------	
    function syllabus($type=''){
	    

		$data['title'] = 'Syllabus';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/syllabus/syllabus', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_syllabus(){
	    	$records['data'] = $this->db->query("SELECT * FROM syllabus")->result_array();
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
				$row['subject'],
				'<a target="_blank" href="'.base_url('uploads/images/syllabus/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_syllabus('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_syllabus/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_syllabus(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/syllabus/';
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
	            $this->db->update('syllabus',$formData);
	            $this->session->set_flashdata('success', 'syllabus has been updated successfully!');
	        } else {
	            $this->db->insert('syllabus',$formData);
	            $this->session->set_flashdata('success', 'syllabus has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/syllabus'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM syllabus WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/syllabus/syllabus_add_edit',$data);
	}
	
	function delete_syllabus($id=""){
	    
	    $this->db->delete('syllabus', array('id' => $id));
        $this->session->set_flashdata('success', 'syllabus has been deleted successfully!');
        redirect(base_url('admin/academics/syllabus'));
	    
	}
	
	#Staff Add/Edit/View/Delete
    //-----------------------------------------------------	
    function staff($type=''){
	    

		$data['title'] = 'Staff';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/staff/staff', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_staff(){
	    	$records['data'] = $this->db->query("SELECT * FROM staffs")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    if($row['document']){
		     $doc = '<a target="_blank" href="'.base_url('uploads/images/staff/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>';
		    } else {
		        $doc = 'NA';
		    }
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				$row['designation'],
				$row['department'],
				$row['subject'],
				'<img src="'.base_url('uploads/images/staff/'.$row['photo']).'" width="100" >',
				$doc,
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_staff('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_staff/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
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
	        
	        if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/staff/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['photo']['name'];
            $config['max_size'] = '1000'; 
            $config['max_width'] = '2000'; 
            $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $uploadData = $this->upload->data();
                $formData['photo'] = $uploadData['file_name'];
            } else {
                $Photo = '';
            }
            }
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/staff/';
            $config['allowed_types'] = '*';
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
                echo $this->upload->display_errors();
                die;
            }
            }
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('staffs',$formData);
	            $this->session->set_flashdata('success', 'Staff has been updated successfully!');
	        } else {
	            $this->db->insert('staffs',$formData);
	            $this->session->set_flashdata('success', 'Staff has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/staff'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM staffs WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/staff/staff_add_edit',$data);
	}
	
	function delete_staff($id=""){
	    
	    $this->db->delete('staffs', array('id' => $id));
        $this->session->set_flashdata('success', 'Staff has been deleted successfully!');
        redirect(base_url('admin/academics/staff'));
	    
	}
	
	
	#Activity Add/Edit/View/Delete
    //-----------------------------------------------------	
    function activity($type=''){
	    

		$data['title'] = 'Activity';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/activity/activity', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_activity(){
	    	$records['data'] = $this->db->query("SELECT * FROM activity")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				// $row['department'],
				$row['subject'],
				'<a target="_blank" href="'.base_url('uploads/images/activity/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_activity('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_activity/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_activity(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/activity/';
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
	            $this->db->update('activity',$formData);
	            $this->session->set_flashdata('success', 'Activity has been updated successfully!');
	        } else {
	            $this->db->insert('activity',$formData);
	            $this->session->set_flashdata('success', 'Activity has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/activity'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM activity WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/activity/activity_add_edit',$data);
	}
	
	function delete_activity($id=""){
	    
	    $this->db->delete('activity', array('id' => $id));
        $this->session->set_flashdata('success', 'Activity has been deleted successfully!');
        redirect(base_url('admin/academics/activity'));
	    
	}
	
	
	
	#pocopso Add/Edit/View/Delete
    //-----------------------------------------------------	
    function pocopso($type=''){
	    

		$data['title'] = 'pocopso';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pocopso/pocopso', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_pocopso(){
	    	$records['data'] = $this->db->query("SELECT * FROM pocopso")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				// $row['department'],
				$row['subject'],
				'<a target="_blank" href="'.base_url('uploads/images/pocopso/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_pocopso('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_pocopso/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_pocopso(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/pocopso/';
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
	            $this->db->update('pocopso',$formData);
	            $this->session->set_flashdata('success', 'pocopso has been updated successfully!');
	        } else {
	            $this->db->insert('pocopso',$formData);
	            $this->session->set_flashdata('success', 'pocopso has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/pocopso'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM pocopso WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/pocopso/pocopso_add_edit',$data);
	}
	
	function delete_pocopso($id=""){
	    
	    $this->db->delete('pocopso', array('id' => $id));
        $this->session->set_flashdata('success', 'pocopso has been deleted successfully!');
        redirect(base_url('admin/academics/pocopso'));
	    
	}
	
	
	#Principal Add/Edit/View/Delete
    //-----------------------------------------------------	
    function principal($type=''){
	    

		$data['title'] = 'Activity';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/principal/principal', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_principal(){
	    	$records['data'] = $this->db->query("SELECT * FROM principal")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				$row['start_date'],
				$row['end_date'],
				'<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_principal('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_principal/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_principal(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
        
	        
	        if($id){
	            $this->db->where('id',$id);
	            $this->db->update('principal',$formData);
	            $this->session->set_flashdata('success', 'Principal has been updated successfully!');
	        } else {
	            $this->db->insert('principal',$formData);
	            $this->session->set_flashdata('success', 'Principal has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/principal'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM principal WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/principal/principal_add_edit',$data);
	}
	
	function delete_principal($id=""){
	    
	    $this->db->delete('principal', array('id' => $id));
        $this->session->set_flashdata('success', 'Principal has been deleted successfully!');
        redirect(base_url('admin/academics/principal'));
	    
	}
	
	function page($slug=''){
	    
	    $data['title'] = str_replace('_',' ',$slug);;
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $slug=$formData['slug'];
	        unset($formData['slug']);
	        unset($formData['submit']);
	        
            if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/pages/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['photo']['name'];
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
                $Photo = '';
            }
            }
	        
	        if($slug){
	            $this->db->where('slug',$slug);
	            $this->db->update('pages',$formData);
	            $this->session->set_flashdata('success', 'page has been updated successfully!');
	        } 
	        //echo $this->db->last_query();die;
				redirect(base_url('admin/academics/page/'.$slug));
	    }
	    
	    
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE slug='$slug'")->row_array();
	    
	    $this->load->view('admin/includes/_header');
		$this->load->view('admin/principal/page', $data);
		$this->load->view('admin/includes/_footer');
	}
	

	
	
	
	#Contact Add/Edit/View/Delete
    //-----------------------------------------------------	
   function contact($type = '') {
    $data['title'] = 'Contact Us';

    $this->load->view('admin/includes/_header');
    $this->load->view('admin/contact/contact', $data);  // adjust this path if needed
    $this->load->view('admin/includes/_footer');
}

	
	//-----------------------------------------------------		
	
	
	function datatable_json_contact() {
    $records['data'] = $this->db->query("SELECT * FROM contact ORDER BY id DESC")->result_array();
    $data = array();
    $i = 0;

    foreach ($records['data'] as $row) {
        $data[] = array(
            ++$i,
            $row['created_date'],
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['subject'],
            $row['message'],
            '<a title="Delete" class="delete btn btn-sm btn-danger" href="' . base_url("admin/academics/delete_contact/" . $row['id']) . '" onclick="return confirm(\'Do you want to delete?\')"><i class="fa fa-trash-o"></i></a>'
        );
    }

    $records['data'] = $data;
    echo json_encode($records);
}
	

	
	function delete_contact($id = "") {
    $id = intval($id);
    $this->db->delete('contact', array('id' => $id));
    $this->session->set_flashdata('success', 'Contact entry has been deleted successfully!');
    redirect(base_url('admin/academics/contact'));
}


	  #school Add/Edit/View/Delete
    //-----------------------------------------------------		
	function school($type=''){
	    

		$data['title'] = 'school List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/school/school_list', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_school(){
	    	$records['data'] = $this->db->query("SELECT * FROM school")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		   
		
			$data[]= array(
				++$i,
		$studentlink =	
				$row['created_date'],			
				$row['class'],
				$row['timing'],
				$row['day'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_school('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_school/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_school(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
	       
            
           
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('school',$formData);
	            $this->session->set_flashdata('success', 'school has been updated successfully!');
	        } else {
	            $this->db->insert('school',$formData);
	            $this->session->set_flashdata('success', 'school has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/school'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM school WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/school/school_add_edit',$data);
	}
	
	function delete_school($id=""){
	    
	    $this->db->delete('school', array('id' => $id));
        $this->session->set_flashdata('success', 'school has been deleted successfully!');
        redirect(base_url('admin/academics/school'));
	    
	}


	 #class Add/Edit/View/Delete
    //-----------------------------------------------------		
	function class($type=''){
	    

		$data['title'] = 'Class List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/class/class_list', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_class(){
	    	$records['data'] = $this->db->query("SELECT * FROM class")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		    if($row['document']){
		     $doc = '<a target="_blank" href="'.base_url('uploads/images/class/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>';
		    } else {
		        $doc = 'NA';
		    }
		
			$data[]= array(
				++$i,
		$studentlink =	
		        $row['created_date'],			
				$row['ptitle'],
				'<img src="'.base_url('uploads/images/class/'.$row['photo']).'" width="100" >',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_class('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_class/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_class(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
	        if (!empty($_FILES['photo']['name'])) {
            $config['upload_path'] = 'uploads/images/class/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = $_FILES['photo']['name'];
            $config['max_size'] = '1000'; 
            $config['max_width'] = '2000'; 
            $config['max_height'] = '2000';

            //Load upload library and initialize configuration
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $uploadData = $this->upload->data();
                $formData['photo'] = $uploadData['file_name'];
            } else {
                $Photo = '';
            }
            }
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/class/';
            $config['allowed_types'] = '*';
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
                $Photo = '';
            }
            }
	        
	        if($id){
	            
	            $this->db->where('id',$id);
	            $this->db->update('class',$formData);
	            $this->session->set_flashdata('success', 'class has been updated successfully!');
	        } else {
	            $this->db->insert('class',$formData);
	            $this->session->set_flashdata('success', 'class has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/class'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM class WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/class/class_add_edit',$data);
	}
	
	function delete_class($id=""){
	    
	    $this->db->delete('class', array('id' => $id));
        $this->session->set_flashdata('success', 'class has been deleted successfully!');
        redirect(base_url('admin/academics/class'));
	    
	}


	#tc Add/Edit/View/Delete
    //-----------------------------------------------------	
    function tc($type=''){
	    

		$data['title'] = 'Tc';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/tc/tc', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_tc(){
	    	$records['data'] = $this->db->query("SELECT * FROM tc")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['class'],
				$row['cat'],
				$row['doi'],
				$row['tcn'],
				'<a target="_blank" href="'.base_url('uploads/images/tc/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_tc('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_tc/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_tc(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/tc/';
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
	            $this->db->update('tc',$formData);
	            $this->session->set_flashdata('success', 'tc has been updated successfully!');
	        } else {
	            $this->db->insert('tc',$formData);
	            $this->session->set_flashdata('success', 'tc has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/tc'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM tc WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/tc/tc_add_edit',$data);
	}
	
	function delete_tc($id=""){
	    
	    $this->db->delete('tc', array('id' => $id));
        $this->session->set_flashdata('success', 'tc has been deleted successfully!');
        redirect(base_url('admin/academics/tc'));
	    
	}



	#tc1 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function tc1($type=''){
	    

		$data['title'] = 'Tc1';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/tc1/tc1', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_tc1(){
	    	$records['data'] = $this->db->query("SELECT * FROM tc1")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['class'],
				$row['admission'],
				$row['name'],
				$row['tcn'],
				'<a target="_blank" href="'.base_url('uploads/images/tc1/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_tc1('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_tc1/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_tc1(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/tc1/';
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
	            $this->db->update('tc1',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2023-24 has been updated successfully!');
	        } else {
	            $this->db->insert('tc1',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2023-24 has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/tc1'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM tc1 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/tc1/tc1_add_edit',$data);
	}
	
	function delete_tc1($id=""){
	    
	    $this->db->delete('tc1', array('id' => $id));
        $this->session->set_flashdata('success', 'TC Issued For The Year 2023-24 has been deleted successfully!');
        redirect(base_url('admin/academics/tc1'));
	    
	}



	#tc2 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function tc2($type=''){
	    

		$data['title'] = 'Tc2';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/tc2/tc2', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_tc2(){
	    	$records['data'] = $this->db->query("SELECT * FROM tc2")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['class'],
				$row['admission'],
				$row['name'],
				$row['tcn'],
				// '<a target="_blank" href="'.base_url('uploads/images/tc2/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_tc2('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_tc2/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_tc2(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/tc2/';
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
	            $this->db->update('tc2',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2018-19 has been updated successfully!');
	        } else {
	            $this->db->insert('tc2',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2018-19 has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/tc2'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM tc2 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/tc2/tc2_add_edit',$data);
	}
	
	function delete_tc2($id=""){
	    
	    $this->db->delete('tc2', array('id' => $id));
        $this->session->set_flashdata('success', 'TC Issued For The Year 2018-19 has been deleted successfully!');
        redirect(base_url('admin/academics/tc2'));
	    
	}



	#tc3 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function tc3($type=''){
	    

		$data['title'] = 'Tc3';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/tc3/tc3', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_tc3(){
	    	$records['data'] = $this->db->query("SELECT * FROM tc3")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['class'],
				$row['admission'],
				$row['name'],
				$row['tcn'],
				// '<a target="_blank" href="'.base_url('uploads/images/tc2/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_tc3('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_tc3/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_tc3(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/tc3/';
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
	            $this->db->update('tc3',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2017-18 has been updated successfully!');
	        } else {
	            $this->db->insert('tc3',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2017-18 has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/tc3'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM tc3 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/tc3/tc3_add_edit',$data);
	}
	
	function delete_tc3($id=""){
	    
	    $this->db->delete('tc3', array('id' => $id));
        $this->session->set_flashdata('success', 'TC Issued For The Year 2017-18 has been deleted successfully!');
        redirect(base_url('admin/academics/tc3'));
	    
	}



	#tc4 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function tc4($type=''){
	    

		$data['title'] = 'Tc4';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/tc4/tc4', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_tc4(){
	    	$records['data'] = $this->db->query("SELECT * FROM tc4")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['name1'],
				$row['name2'],
				// '<a target="_blank" href="'.base_url('uploads/images/tc2/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_tc4('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_tc4/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_tc4(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/tc4/';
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
	            $this->db->update('tc4',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2015 has been updated successfully!');
	        } else {
	            $this->db->insert('tc4',$formData);
	            $this->session->set_flashdata('success', 'TC Issued For The Year 2015 has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/tc4'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM tc4 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/tc4/tc4_add_edit',$data);
	}
	
	function delete_tc4($id=""){
	    
	    $this->db->delete('tc4', array('id' => $id));
        $this->session->set_flashdata('success', 'TC Issued For The Year 2015 has been deleted successfully!');
        redirect(base_url('admin/academics/tc4'));
	    
	}



	#syllabus1 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function syllabus1($type=''){
	    

		$data['title'] = 'Syllabus1';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/syllabus1/syllabus1', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_syllabus1(){
	    	$records['data'] = $this->db->query("SELECT * FROM syllabus1")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['board'],
				$row['code'],
				$row['subject'],
				
				'<a target="_blank" href="'.base_url('uploads/images/syllabus1/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_syllabus1('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_syllabus1/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_syllabus1(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/syllabus1/';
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
	            $this->db->update('syllabus1',$formData);
	            $this->session->set_flashdata('success', 'syllabus IX-X has been updated successfully!');
	        } else {
	            $this->db->insert('syllabus1',$formData);
	            $this->session->set_flashdata('success', 'syllabus IX-X has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/syllabus1'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM syllabus1 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/syllabus1/syllabus1_add_edit',$data);
	}
	
	function delete_syllabus1($id=""){
	    
	    $this->db->delete('syllabus1', array('id' => $id));
        $this->session->set_flashdata('success', 'syllabus IX-X has been deleted successfully!');
        redirect(base_url('admin/academics/syllabus1'));
	    
	}



	#Contactt Add/Edit/View/Delete
    //-----------------------------------------------------	
   function contactt($type = '') {
    $data['title'] = 'Contactt Us';

    $this->load->view('admin/includes/_header');
    $this->load->view('admin/contactt/contactt', $data);  // adjust this path if needed
    $this->load->view('admin/includes/_footer');
}

	
	//-----------------------------------------------------		
	
	
	function datatable_json_contactt() {
    $records['data'] = $this->db->query("SELECT * FROM contactt ORDER BY id DESC")->result_array();
    $data = array();
    $i = 0;

    foreach ($records['data'] as $row) {
        $data[] = array(
            ++$i,
            $row['created_date'],
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['subject'],
            $row['message'],
            '<a title="Delete" class="delete btn btn-sm btn-danger" href="' . base_url("admin/academics/delete_contactt/" . $row['id']) . '" onclick="return confirm(\'Do you want to delete?\')"><i class="fa fa-trash-o"></i></a>'
        );
    }

    $records['data'] = $data;
    echo json_encode($records);
}
	

	
	function delete_contactt($id = "") {
    $id = intval($id);
    $this->db->delete('contactt', array('id' => $id));
    $this->session->set_flashdata('success', 'Contactt entry has been deleted successfully!');
    redirect(base_url('admin/academics/contactt'));
}



#CAREER Add/Edit/View/Delete
    //-----------------------------------------------------	
   function career($type = '') {
    $data['title'] = 'Career Us';

    $this->load->view('admin/includes/_header');
    $this->load->view('admin/career/career', $data);  // adjust this path if needed
    $this->load->view('admin/includes/_footer');
}

	
	//-----------------------------------------------------		
	
	
	function datatable_json_career() {
    $records['data'] = $this->db->query("SELECT * FROM career ORDER BY id DESC")->result_array();
    $data = array();
    $i = 0;

    foreach ($records['data'] as $row) {
        $data[] = array(
            ++$i,
            $row['created_date'],
            $row['post'],
            $row['name'],
            $row['location'],
            $row['qualification'],
            $row['experience'],
			$row['phone'],
			$row['email'],
			$row['message'],
			$row['pin'],
			'<a target="_blank" href="'.base_url('uploads/images/career/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
            '<a title="Delete" class="delete btn btn-sm btn-danger" href="' . base_url("admin/academics/delete_career/" . $row['id']) . '" onclick="return confirm(\'Do you want to delete?\')"><i class="fa fa-trash-o"></i></a>'
        );
    }

    $records['data'] = $data;
    echo json_encode($records);
}
	

	
	function delete_career($id = "") {
    $id = intval($id);
    $this->db->delete('career', array('id' => $id));
    $this->session->set_flashdata('success', 'career entry has been deleted successfully!');
    redirect(base_url('admin/academics/career'));
}

	
	


		

}

?>