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
				$row['role'],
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
	
	
	#Program Add/Edit/View/Delete
    //-----------------------------------------------------	
    function program($type=''){
	    

		$data['title'] = 'Faculty List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/program/program', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_program(){
	    	$records['data'] = $this->db->query("SELECT * FROM program")->result_array();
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
				'<a target="_blank" href="'.base_url('uploads/images/program/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_program('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_program/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_program(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/program/';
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
	            $this->db->update('program',$formData);
	            $this->session->set_flashdata('success', 'program has been updated successfully!');
	        } else {
	            $this->db->insert('program',$formData);
	            $this->session->set_flashdata('success', 'program has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/program'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM program WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/program/program_add_edit',$data);
	}
	
	function delete_program($id=""){
	    
	    $this->db->delete('program', array('id' => $id));
        $this->session->set_flashdata('success', 'program has been deleted successfully!');
        redirect(base_url('admin/academics/program'));
	    
	}
	
	#facility Add/Edit/View/Delete
    //-----------------------------------------------------	
    function facility($type=''){
	    

		$data['title'] = 'facility';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/facility/facility', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_facility(){
	    	$records['data'] = $this->db->query("SELECT * FROM facility")->result_array();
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
				'<a target="_blank" href="'.base_url('uploads/images/facility/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_facility('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_facility/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_facility(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/facility/';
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
	            $this->db->update('facility',$formData);
	            $this->session->set_flashdata('success', 'facility has been updated successfully!');
	        } else {
	            $this->db->insert('facility',$formData);
	            $this->session->set_flashdata('success', 'facility has been added successfully!');
	        }
	        
				redirect(base_url('admin/academics/facility'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM facility WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/facility/facility_add_edit',$data);
	}
	
	function delete_facility($id=""){
	    
	    $this->db->delete('facility', array('id' => $id));
        $this->session->set_flashdata('success', 'facility has been deleted successfully!');
        redirect(base_url('admin/academics/facility'));
	    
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
				$row['department'],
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
	
	
	#Activity Add/Edit/View/Delete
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
    function contact($type=''){
	    

		$data['title'] = 'Contact';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/contact/contact', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_contact(){
	    	$records['data'] = $this->db->query("SELECT * FROM contact")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['name'],
				$row['email'],
				$row['phone'],
				$row['subject'],
				$row['subject'],
				'<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/academics/delete_contact/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	

	
	function delete_contact($id=""){
	    
	    $this->db->delete('contact', array('id' => $id));
        $this->session->set_flashdata('success', 'contact has been deleted successfully!');
        redirect(base_url('admin/academics/contact'));
	    
	}
	
    

}

?>