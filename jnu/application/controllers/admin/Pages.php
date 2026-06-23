<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends MY_Controller {

	public function __construct(){

		parent::__construct();
		auth_check(); // check login auth
	}
	
	public function index(){
	    
	    $data['title'] = '';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pages/pages', $data);
		$this->load->view('admin/includes/_footer');
	    
	}
	
	function datatable_json_pages(){
	    	$records['data'] = $this->db->query("SELECT * FROM pages")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{
		    
		    if($row['page_type']=="Content"){
		        $edit_url = '<a title="Upload" class="delete btn btn-sm btn-success" href='.base_url("admin/pages/upload_content/".$row['slug']).' > <i class="fa fa-upload"></i></a>';
		    } else {
		        $edit_url = '<a title="Upload" class="delete btn btn-sm btn-success" href='.base_url("admin/pages/upload_document/".$row['slug']).' > <i class="fa fa-upload"></i></a>';
		    }
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['page_name'],
				$row['slug'],
				$row['page_type'],
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="edit_page('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>'
				.$edit_url,
			);
		}
		$records['data']=$data;
		echo json_encode($records);	
	}
	
	function edit_page(){
	    
	    if($this->input->post('submit')){
	        $formData = $this->input->post();
	        $id = $formData['id'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
	        
	        if($id){
	            $this->db->where('id',$id);
	            $this->db->update('pages',$formData);
	            $this->session->set_flashdata('success', 'Page has been updated successfully!');
	        } else {
	            $this->db->insert('pages',$formData);
	            $this->session->set_flashdata('success', 'Page has been added successfully!');
	        }
	        
				redirect(base_url('admin/pages'));
	    }
	    
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM pages WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/pages/edit_page',$data);
	}
	
	function upload_content($slug=''){
	    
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
		$this->load->view('admin/pages/page', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	#Calender Add/Edit/View/Delete
    //-----------------------------------------------------	
    function upload_document($type=''){
	    

		$data['slug'] = $type;

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pages/upload_document', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_document($slug=""){
	    	$records['data'] = $this->db->query("SELECT * FROM page_data WHERE slug='$slug'")->result_array();
		$data = array();

		$i=0;
		foreach ($records['data']   as $row) 
		{  
		
			$data[]= array(
				++$i,
		$studentlink =				
				$row['created_date'],
				$row['title'],
				'<a target="_blank" href="'.base_url('uploads/images/page_data/'.$row['document']).'"><i class="fa fa-file-pdf-o " style="font-size: 40px;"></i></a>',
				

				'
				<a title="Edit" class="update btn btn-sm btn-warning" onclick="add_event('.$row['id'].')"> <i class="fa fa-pencil-square-o"></i></a>
				<a title="Delete" class="delete btn btn-sm btn-danger" href='.base_url("admin/pages/delete_document/".$row['id'].'/'.$row['slug']).' title="Delete" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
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
	        $slug = $formData['slug'];
	        unset($formData['id']);
	        unset($formData['submit']);
	        
            
            if (!empty($_FILES['document']['name'])) {
            $config['upload_path'] = 'uploads/images/page_data/';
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
	            unset($formData['slug']);
	            $this->db->where('id',$id);
	            $this->db->update('page_data',$formData);
	            $this->session->set_flashdata('success', 'Document has been updated successfully!');
	        } else {
	            $this->db->insert('page_data',$formData);
	            $this->session->set_flashdata('success', 'Document has been added successfully!');
	        }
	        
				redirect(base_url('admin/pages/upload_document/'.$slug));
	    }
	    
	    $data['slug'] = $_POST['slug']?$_POST['slug']:'';
	    $data['id'] = $_POST['id']?$_POST['id']:'';
	    $data['row'] = $this->db->query("SELECT * FROM page_data WHERE id='$_POST[id]'")->row_array();
	    $this->load->view('admin/pages/document_add_edit',$data);
	}
	
	function delete_document($id="",$sluge=""){
	    
	    $this->db->delete('page_data', array('id' => $id));
        $this->session->set_flashdata('success', 'Document has been deleted successfully!');
        redirect(base_url('admin/pages/upload_document/'.$sluge));
	    
	}

	//----------------------------------------------------------------
	public function invoice(){

		$data['title'] = '';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pages/invoice', $data);
		$this->load->view('admin/includes/_footer');
	}

	//---------------------------------------------------------------
	public function profile(){

		$data['title'] = '';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pages/profile', $data);
		$this->load->view('admin/includes/_footer');
	}

	//---------------------------------------------------------------
	public function login(){

		$data['title'] = '';
		$data['navbar'] = false;
		$data['sidebar'] = false;
		$data['footer'] = false;

		$this->load->view('admin/includes/_header' , $data);
		$this->load->view('admin/pages/login', $data);
		$this->load->view('admin/includes/_footer' , $data);
	}

	//---------------------------------------------------------------
	public function register(){

		$data['title'] = '';
		$data['navbar'] = false;
		$data['sidebar'] = false;
		$data['footer'] = false;

		$this->load->view('admin/includes/_header' , $data);
		$this->load->view('admin/pages/register', $data);
		$this->load->view('admin/includes/_footer' , $data);
	}

	//---------------------------------------------------------------
	public function lockscreen(){

		$data['title'] = '';
		$data['navbar'] = false;
		$data['sidebar'] = false;
		$data['footer'] = false;
		
		$this->load->view('admin/includes/_header' , $data);
		$this->load->view('admin/pages/lockscreen', $data);
		$this->load->view('admin/includes/_footer' , $data);

	}

	

	//---------------------------------------------------------------
	public function pace(){

		$data['title'] = '';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/pages/pace', $data);
		$this->load->view('admin/includes/_footer');
	}

}

?>
