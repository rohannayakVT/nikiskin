<?php
	class Student_model extends CI_Model{
		 private $_countryID;
         private $_stateID;
 public function __construct() {
        $this->load->database();
	
        $this->imgTbl = 'student'; 
    }
	
    // set country id
    public function setCountryID($countryID) {
        return $this->_countryID = $countryID;
    }
    // set state id
    public function setStateID($stateID) {
        return $this->_stateID = $stateID;
    }

		public function add_student($data){
			$this->db->insert('ci_student', $data);
			return true;
		}

		//---------------------------------------------------
		// get all student for server-side datatable processing (ajax based)
		public function get_all_student(){
			$this->db->select('*');
			$this->db->where('is_admin',0);
			return $this->db->get('ci_student')->result_array();
		}


		//---------------------------------------------------
		// Get student detial by ID
		public function get_student_by_id($id){
			$query = $this->db->get_where('ci_student', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit student Record
		public function edit_student($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_student', $data);
			return true;
		}
					
				

		//---------------------------------------------------
		// Change student status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_student');
		} 
		
	

    public function getAllCountries() {
        //$this->db->select(array('c.id as country_id',  'c.stream_name as stream_name'));
        $this->db->from('ci_stream');
        $query = $this->db->get();
        return $query->result_array();
    }

    // get state method
    public function getStates() {
        //$this->db->select(array('s.id as state_id', 's.country_id', 's.name as state_name'));
        $this->db->from('ci_clasection');
        $this->db->where('sid', $this->_countryID);
        $query = $this->db->get();
        return $query->result_array();
    }

    // get city method
    public function getCities() {
        $this->db->select(array('i.id as city_id', 'i.name as city_name', 'i.state_id'));
        $this->db->from('cities as i');
        $this->db->where('i.state_id', $this->_stateID);
        $query = $this->db->get();
        return $query->result_array();
    }
	public function get_clasection_by_id($id){
			$query = $this->db->get_where('ci_clasection', array('id' => $id));
			return $result = $query->row_array();
		}
		
		public function insert_student($keyword)
        {
        $dataa = $this->db
     ->query("SELECT * from  ci_student where barcode_no='$keyword' ")
     ->row();
          $st_id = $dataa->id;    
          $data = $this->db
     ->query("SELECT * from  st_studentissue  where barcode_no='$keyword'")
     ->row();
    
      // echo  $this->db->last_query();
     
    // $barcode_no = $data->barcode_no;
    
	  if(!$barcode_no and $keyword) {
            $sql = "INSERT INTO st_studentissue (barcode_no, st_id) VALUES ('$keyword','$st_id')";
          $query  =   $this->db->query($sql);
         // echo ($this->db->last_query());
        return true;
        
	  }    
	    
        }
        
        
        
        
      public  function saverecords($username,$barcode_no,$barcode_image,$firstname,$lastname,$sid,$cid,$subject,$session,$email,$mobile_no,$roll_no,$gender,$address)
	{
	    
	    $data_class = $this->db
     ->query("SELECT * FROM ci_stream where stream_name='$sid'")
     ->row();
     $stream_id = $data_class->id;
      $data_class = $this->db
     ->query("SELECT * FROM ci_clasection where name='$cid'")
     ->row();
     $class_id = $data_class->id;
     
      $data_class = $this->db
     ->query("SELECT * FROM ci_subject where name='$subject'")
     ->row();
     $subject_id = $data_class->id;
	   
		 $query="INSERT INTO ci_student (username,barcode_no,barcode_image,firstname,lastname,sid,cid,subject,session,email,mobile_no,roll_no,gender,address) VALUES ('$username','$barcode_no','$barcode_image','$firstname','$lastname','$stream_id','$class_id','$subject_id','$session','$email','$mobile_no','$roll_no','$gender','$address')";
		$this->db->query($query);
//	echo $this->db->last_query();
//exit;
       
           //exit;
		
	}

        public function insertImage($data = array()) { 
        if(!empty($data)){ 
             
            // Insert gallery data 
            $insert = $this->db->insert_batch($this->imgTbl, $data); 
             
            // Return the status 
            return $insert?$this->db->insert_id():false; 
        } 
        return false; 
    }  

	}

?>