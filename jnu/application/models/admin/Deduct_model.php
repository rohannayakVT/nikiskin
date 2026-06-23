<?php
ini_set("display_errors",0);
	class Deduct_model extends CI_Model{

		public function add_deduct($data){
			$this->db->insert('ci_issue', $data);
			//echo $this->db->last_query();
			//exit;
			return true;
		}
		function insertData($tbl, $userData) {
        $this->db->insert($tbl, $userData);
        $insert_id = $this->db->insert_id();
        //echo $this->db->last_query();
        //exit;
        return $insert_id;
    }
		
		public function return_deduct($data){
			$this->db->update('ci_issue', $data);
			//echo $this->db->last_query();
			//exit;
			return true;
		}

		//---------------------------------------------------
		// get all shelf for server-side datatable processing (ajax based)
		public function get_all_deduct(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			$this->db->order_by("id", "desc");
			return $this->db->get('ci_issue')->result_array();
		}

  	public function getStudentlist($data = array()){
  	   
   	      
   	        $this->db->select('*');
           $this->db->from('ci_issue');
          
	  //exit;
         
	     
       
		if (!empty($data['stream'])) {
		    $this->db->where("ci_issue.stream = '".$data['stream']."'");
		   
		}
	  if (!empty($data['class'])) {
		    $this->db->where("ci_issue.class = '".$data['class']."'");
		}
		
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
		$this->db->group_by('ci_issue.student_id');
		$this->db->order_by("ci_issue.book_accs", "desc");
		
     
		$res = $this->db->get()->result_array();
      
	   //exit;
	    return $res;
       	}
       	
	function userDetail($tbl, $fieldName, $fieldVal) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);		
        $this->db->where("$fieldName = ", $fieldVal);		
        //$this->db->limit(1);

        $query = $this->db->get();
		//echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $data = $query->row_array();
        }
        //print_r($data);
        return $data;
    }
    function userDetails($tbl, $fieldName, $fieldVal) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);
        $this->db->where("$fieldName = ", $fieldVal);
        //$this->db->limit(1);

        $query = $this->db->get();
       // echo $this->db->last_query();
       // exit;
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
        }
        //print_r($data);
        return $data;
    }
		function record_exist($tbl,$fld_name1, $fld_val1,$fld_name2, $fld_val2,$fld_name3, $fld_val3,$fld_name4, $fld_val4) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);
        $this->db->where("$fld_name1 = ", $fld_val1);
		$this->db->where("$fld_name2 = ", $fld_val2);
		$this->db->where("$fld_name3 = ", $fld_val3);
		$this->db->where("$fld_name4 = ", '0');
	
	
        if (!empty($userId)) {
            $this->db->where($cond, $userId);
        }
        $this->db->limit(1);

        $query = $this->db->get();
	// echo $this->db->last_query(); exit;
        $row_cnt = $query->num_rows();
        return $row_cnt;
    }
     function listingAll($tbl, $ascdesc, $fieldVal, $user_type = "") {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);
		if($user_type) {
        $this->db->where($user_type);
		}
        $this->db->order_by($fieldVal, $ascdesc);

        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $data = $query->result_array();
        }
        //print_r($data);
        return $data;
    }
    public function get_all_deducts(){
			$this->db->select('*');
			$this->db->where('return_date',0);
			$this->db->order_by('id', 'desc');
			return $this->db->get('ci_issue')->result_array();
		}
		
	public function getDayReport($data = array()){
     
		
   	    $this->db->select('*');
        $this->db->from('ci_issue');
      
        // print_r($this->db->last_query()); 
         // exit;		

 //	if (!empty($data['created_at'])) {
//	     $this->db->where("observation.created_at = '".$data['event_datetime']."'");
	// 	}
	 
		
	//	if (!empty($data['start_date'])) {
		     $start_date = $data['start_date'];
        //  $this->db->where("ci_issue.order_date = '" . $data['start_date'] . "'");
 	 
    //	}
 	  	//if (!empty($data['end_date'])) {
 	    	 
 	//	$this->db->where("(ci_issue.order_date) =  '" . $data['end_date'] . "'");
 		
    //	}
     if (!empty($data['start_date']) AND !empty($data['end_date'])) {
         $start_date = $data['start_date'];
          $end_date = $data['end_date'];
         
    $this->db->where('(order_date) BETWEEN "'.($start_date). '" and "'.$end_date.'"');
    	 $this->db->where("ci_issue.return_status = '0'");
 	 
     }
    	
  	 
		// echo $this->db->last_query() ;
		$this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
	//	$this->db->group_by('observation.id');
       
		$res = $this->db->get()->result_array();
	//	print "<pre>";print_r($res);exit;
 // echo $this->db->last_query() ; exit;
	  
	    return $res;
	    
	    
	} 


	}

?>