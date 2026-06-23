<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Appointment extends MY_Controller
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
	
	#appointment Add/Edit/View/Delete
    //-----------------------------------------------------	
    function index($type=''){
	    

		$data['title'] = 'Appointment';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/appointment/appointment', $data);
		$this->load->view('admin/includes/_footer');
	}
	
	//-----------------------------------------------------		
	
	
	function datatable_json_appointment(){
    $records['data'] = $this->db->query("SELECT * FROM appointment ORDER BY created_date DESC")->result_array();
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
            $row['date'],
            $row['time'],
            $row['type'],
            '<a title="Delete" class="delete btn btn-sm btn-danger" href="'.base_url("admin/appointment/delete_appointment/".$row['id']).'" onclick="return confirm(\'Do you want to delete ?\')"> <i class="fa fa-trash-o"></i></a>'
        );
    }

    $records['data'] = $data;
    echo json_encode($records);	
}

	

	
	function delete_appointment($id=""){
	    
	    $this->db->delete('appointment', array('id' => $id));
        $this->session->set_flashdata('success', 'Book An Appointment has been deleted successfully!');
        redirect(base_url('admin/appointment'));
	    
	}
	
    

}

?>