<?php defined('BASEPATH') OR exit('No direct script access allowed');



class Dashboard extends My_Controller {

	public function __construct(){

		parent::__construct();

		auth_check(); // check login auth

		$this->rbac->check_module_access();

		if($this->uri->segment(3) != '')
		$this->rbac->check_operation_access();

		$this->load->model('admin/dashboard_model', 'dashboard_model');
		
		$this->load->model('admin/book_model', 'book_model');
		

	}

	//--------------------------------------------------------------------------

	public function index(){

		$data['title'] = 'Dashboard';
		 $data['member_count'] = $this->db
        ->where('is_allowed', 1)
        ->count_all_results('registrations');

    // Non Members (is_allowed = 0)
    $data['non_member_count'] = $this->db
        ->where('is_allowed', 0)
        ->count_all_results('registrations');

    // Life Members (is_allowed = 1 AND type = life)
    $data['life_member_count'] = $this->db
        ->where('is_allowed', 1)
        ->where('type', 'life')
        ->count_all_results('registrations');

    // Annual Members (is_allowed = 1 AND type = annual)
    $data['annual_member_count'] = $this->db
        ->where('is_allowed', 1)
        ->where('type', 'annual')
        ->count_all_results('registrations');


		// Count of active testimonials
$data['testimonial_count'] = $this->db
    ->where('status', 1)
    ->count_all_results('testimonial');

	   // Gallery
       $data['gallery_count'] = $this->db->count_all_results('gallery');
// Souvenir count
$data['souvenir_count'] = $this->db->count_all_results('souvenir');
// Contact count
$data['contact_count'] = $this->db->count_all_results('contact');



		$this->load->view('admin/includes/_header', $data);

    	$this->load->view('admin/dashboard/general');

    	$this->load->view('admin/includes/_footer');
		
		//$this->data['total_products'] = $this->model_products->countTotalProducts();

	}

	//--------------------------------------------------------------------------

	public function index_1(){

		$data['all_users'] = $this->dashboard_model->get_all_users();

		$data['active_users'] = $this->dashboard_model->get_active_users();

		$data['deactive_users'] = $this->dashboard_model->get_deactive_users();

		$data['title'] = 'Dashboard';

		$this->load->view('admin/includes/_header', $data);

    	$this->load->view('admin/dashboard/index', $data);

    	$this->load->view('admin/includes/_footer');

	}



	//--------------------------------------------------------------------------

	public function index_2(){

		$data['title'] = 'Dashboard';


		$this->load->view('admin/includes/_header');

    	$this->load->view('admin/dashboard/index2');

    	$this->load->view('admin/includes/_footer');

	}



	//--------------------------------------------------------------------------

	public function index_3(){

		$data['title'] = 'Dashboard';

		$this->load->view('admin/includes/_header');

    	$this->load->view('admin/dashboard/index3');

    	$this->load->view('admin/includes/_footer');

	}


}
?>	