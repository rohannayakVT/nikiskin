<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $language = $this->session->userdata('language')?$this->session->userdata('language'):'english';
        $this->lang->load("site",$language);
    }

	public function index()
	{
		// $data['noticee'] = $this->db->query("SELECT * FROM noticee ORDER BY id DESC")->result_array();
		$this->load->view('common/header');
		$this->load->view('index');
		$this->load->view('common/footer');
	}
		
public function index_form()
{
    if ($this->input->post('submit')) {
        $data = [
            'name'         => $this->input->post('name'),
            'email'        => $this->input->post('email'),
            'date'         => $this->input->post('date'),
            'time'         => $this->input->post('time'),
            'type'         => $this->input->post('type'),
            'created_date' => date('Y-m-d H:i:s'),
        ];

        // Insert into appointments table
        if ($this->db->insert('appointment', $data)) {
            redirect(base_url('home/index?status=success'));
        } else {
            log_message('error', 'Insert failed: ' . print_r($this->db->error(), true));
            redirect(base_url('home/index?status=error'));
        }
    } else {
        redirect(base_url('home/index?status=invalid'));
    }
}

	
		public function demo()
	{
		// $data['noticee'] = $this->db->query("SELECT * FROM noticee ORDER BY id DESC")->result_array();
		$this->load->view('common/header');
		$this->load->view('demo');
		$this->load->view('common/footer');
	}

	public function about()
	{
	    $data['livelihood'] = $this->db->query("SELECT * FROM about ORDER BY id DESC")->result_array();
		$this->load->view('common/header');
		$this->load->view('about',$data);
		$this->load->view('common/footer');
	}

	public function service()
	{
	    $data['livelihood'] = $this->db->query("SELECT * FROM service ORDER BY id DESC")->result_array();
		$this->load->view('common/header');
		$this->load->view('service',$data);
		$this->load->view('common/footer');
	}

	public function appointment()
	{
		$this->load->view('common/header');
		$this->load->view('appointment');
		$this->load->view('common/footer');
	}

	public function appointment_form()
{
    echo "Form submitted!<br>";

    if ($this->input->post('submit')) {
        echo "Submit button clicked.<br>";
        print_r($this->input->post());

        // Only take the fields needed for DB
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'date' => $this->input->post('date'),
            'time' => $this->input->post('time'),
            'type' => $this->input->post('type'),
            'created_date' => date('Y-m-d H:i:s'),
        ];

        // Try insert and check result
        $inserted = $this->db->insert('appointment', $data);

        if ($inserted) {
            echo "Data inserted successfully!";
            redirect(base_url('home/appointment?status=success'));
        } else {
            echo "Insert failed:<br>";
            print_r($this->db->error());
        }
    } else {
        echo "Something went wrong.<br>";
    }
}

	public function contact()
	{
	    $data['status'] = $this->input->get('status'); // ✅ Now $data is defined
		$this->load->view('common/header');
		$this->load->view('contact');
		$this->load->view('common/footer');
	}

	public function contact_form()
{
    echo "Form submitted!<br>";

    if ($this->input->post('submit')) {
        echo "Submit button clicked.<br>";
        print_r($this->input->post());

        // Only take the fields needed for DB
        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'service' => $this->input->post('service'),
            'message' => $this->input->post('message'),
            'created_date' => date('Y-m-d H:i:s'),
        ];

        // Try insert and check result
        $inserted = $this->db->insert('contact', $data);

        if ($inserted) {
            echo "Data inserted successfully!";
            redirect(base_url('home/contact?status=success'));
        } else {
            echo "Insert failed:<br>";
            print_r($this->db->error());
        }
    } else {
        echo "Something went wrong.<br>";
    }
}
	








}



