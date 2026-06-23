<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends MY_Controller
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
	
	#Contact Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'Contact';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/contact/contact', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_contact(){
    $records['data'] = $this->db->query("SELECT * FROM contact ORDER BY created_date DESC")->result_array();
    $data = array();
    $i = 0;

    foreach ($records['data'] as $row) 
    {  
        
         // Time :
    $date = new DateTime($row['created_date'], new DateTimeZone('UTC'));
    $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
        
        $data[] = array(
            ++$i,
            
            $date->format('Y-m-d') . '<br>' . $date->format('h:i A'),
            	
            $row['name'],
            $row['email'],
            $row['phone'],
            $row['service'],
            $row['message'],
            '<a title="Delete" class="delete btn btn-sm btn-danger" href="'.base_url("admin/contact/delete_contact/".$row['id']).'" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
        );
    }

    $records['data'] = $data;
    echo json_encode($records);	
}

	

	
	function delete_contact($id=""){
	    
	    $this->db->delete('contact', array('id' => $id));
        $this->session->set_flashdata('success', 'contact has been deleted successfully!');
        redirect(base_url('admin/contact'));
	    
	}
	
    

}

?>