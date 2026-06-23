<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Examination extends MY_Controller
{
    function __construct(){

        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

		$this->load->model('admin/admin_model', 'admin');
		$this->load->model('admin/Activity_model', 'activity_model');
    }
 
	#general Add/Edit/View/Delete
    //-----------------------------------------------------	
    function general($type=''){
	    

		$data['title'] = 'General';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/general/general', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_general(){
	    	$records['data'] = $this->db->query("SELECT * FROM general")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['information'],
				$row['details'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_general('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_general/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_general(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/general/';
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
	            $this->db->update('general',$formData);
	            $this->session->set_flashdata('success', 'general has been updated successfully!');
	        } else {
	            $this->db->insert('general',$formData);
	            $this->session->set_flashdata('success', 'general has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/general'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM general WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/general/general_add_edit',$data);
	}
	
	function delete_general($id=""){
	    
	    $this->db->delete('general', array('id' => $id));
        $this->session->set_flashdata('success', 'general has been deleted successfully!');
        redirect(base_url('admin/examination/general'));
	    
	}



		#document Add/Edit/View/Delete
    //-----------------------------------------------------	
    function document($type=''){
	    

		$data['title'] = 'Document';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/document/document', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_document(){
	    	$records['data'] = $this->db->query("SELECT * FROM document")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['information'],
				'<a target="_blank" href="'.base_url('uploads/images/document/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_document('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_document/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_document(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/document/';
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
	            $this->db->update('document',$formData);
	            $this->session->set_flashdata('success', 'document has been updated successfully!');
	        } else {
	            $this->db->insert('document',$formData);
	            $this->session->set_flashdata('success', 'document has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/document'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM document WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/document/document_add_edit',$data);
	}
	
	function delete_document($id=""){
	    
	    $this->db->delete('document', array('id' => $id));
        $this->session->set_flashdata('success', 'document has been deleted successfully!');
        redirect(base_url('admin/examination/document'));
	    
	}


#result Add/Edit/View/Delete
    //-----------------------------------------------------	
    function result($type=''){
	    

		$data['title'] = 'Result';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/result/result', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_result(){
	    	$records['data'] = $this->db->query("SELECT * FROM result")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['information'],
				'<a target="_blank" href="'.base_url('uploads/images/result/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_result('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_result/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_result(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/result/';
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
	            $this->db->update('result',$formData);
	            $this->session->set_flashdata('success', 'result has been updated successfully!');
	        } else {
	            $this->db->insert('result',$formData);
	            $this->session->set_flashdata('success', 'result has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/result'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM result WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/result/result_add_edit',$data);
	}
	
	function delete_result($id=""){
	    
	    $this->db->delete('result', array('id' => $id));
        $this->session->set_flashdata('success', 'result has been deleted successfully!');
        redirect(base_url('admin/examination/result'));
	    
	}



	#result1 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function result1($type=''){
	    

		$data['title'] = 'Result1';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/result1/result1', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_result1(){
	    	$records['data'] = $this->db->query("SELECT * FROM result1")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['year'],
				$row['std'],
				$row['passed'],
				$row['percentage'],
				$row['remark'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_result1('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_result1/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_result1(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/result1/';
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
	            $this->db->update('result1',$formData);
	            $this->session->set_flashdata('success', 'result1 has been updated successfully!');
	        } else {
	            $this->db->insert('result1',$formData);
	            $this->session->set_flashdata('success', 'result1 has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/result1'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM result1 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/result1/result1_add_edit',$data);
	}
	
	function delete_result1($id=""){
	    
	    $this->db->delete('result1', array('id' => $id));
        $this->session->set_flashdata('success', 'result1 has been deleted successfully!');
        redirect(base_url('admin/examination/result1'));
	    
	}




		#result2 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function result2($type=''){
	    

		$data['title'] = 'Result2';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/result2/result2', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_result2(){
	    	$records['data'] = $this->db->query("SELECT * FROM result2")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['year'],
				$row['std'],
				$row['passed'],
				$row['percentage'],
				$row['remark'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_result2('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_result2/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_result2(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/result2/';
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
	            $this->db->update('result2',$formData);
	            $this->session->set_flashdata('success', 'result2 has been updated successfully!');
	        } else {
	            $this->db->insert('result2',$formData);
	            $this->session->set_flashdata('success', 'result2 has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/result2'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM result2 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/result2/result2_add_edit',$data);
	}
	
	function delete_result2($id=""){
	    
	    $this->db->delete('result2', array('id' => $id));
        $this->session->set_flashdata('success', 'result2 has been deleted successfully!');
        redirect(base_url('admin/examination/result2'));
	    
	}


		#staff2 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function staff2($type=''){
	    

		$data['title'] = 'Staff2';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/staff2/staff2', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_staff2(){
	    	$records['data'] = $this->db->query("SELECT * FROM staff2")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['information'],
				$row['details'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_staff2('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_staff2/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_staff2(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/staff2/';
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
	            $this->db->update('staff2',$formData);
	            $this->session->set_flashdata('success', 'staff2 has been updated successfully!');
	        } else {
	            $this->db->insert('staff2',$formData);
	            $this->session->set_flashdata('success', 'staff2 has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/staff2'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM staff2 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/staff2/staff2_add_edit',$data);
	}
	
	function delete_staff2($id=""){
	    
	    $this->db->delete('staff2', array('id' => $id));
        $this->session->set_flashdata('success', 'staff2 has been deleted successfully!');
        redirect(base_url('admin/examination/staff2'));
	    
	}




			#school1 Add/Edit/View/Delete
    //-----------------------------------------------------	
    function school1($type=''){
	    

		$data['title'] = 'School1';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/school1/school1', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_school1(){
	    	$records['data'] = $this->db->query("SELECT * FROM school1")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['information'],
				$row['details'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_school1('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/examination/delete_school1/".$row['id']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	//-----------------------------------------------------		
	
	function add_edit_school1(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/school1/';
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
	            $this->db->update('school1',$formData);
	            $this->session->set_flashdata('success', 'school1 has been updated successfully!');
	        } else {
	            $this->db->insert('school1',$formData);
	            $this->session->set_flashdata('success', 'school1 has been added successfully!');
	        }
	        
				redirect(base_url('admin/examination/school1'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM school1 WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/school1/school1_add_edit',$data);
	}
	
	function delete_school1($id=""){
	    
	    $this->db->delete('school1', array('id' => $id));
        $this->session->set_flashdata('success', 'school1 has been deleted successfully!');
        redirect(base_url('admin/examination/school1'));
	    
	}






	
	


		

}

?>