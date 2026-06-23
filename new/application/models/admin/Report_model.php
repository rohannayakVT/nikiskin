<?php
	class Report_model extends CI_Model{
		 private $_countryID;
         private $_stateID;

    // set country id
    public function setCountryID($countryID) {
        return $this->_countryID = $countryID;
    }
    // set state id
    public function setStateID($stateID) {
        return $this->_stateID = $stateID;
    }

		public function add_report($data){
			$this->db->insert('ci_account', $data);
			return true;
		}

		//---------------------------------------------------
		// get all student for server-side datatable processing (ajax based)
		public function get_all_report(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_student')->result_array();
			
		}


		//---------------------------------------------------
		// Get student detial by ID
		public function get_report_by_id($id){
			$query = $this->db->get_where('ci_student', array('id' => $id));
			return $result = $query->row_array();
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
	  
 
     public function get_all_reports($filter=''){
       date_default_timezone_set('Asia/Kolkata');
                 $dates = date('Y-m-d');

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
		//	$this->db->select(' ci_account');
		  if($filter['keywordfrom'] && $filter['keywordto']){
                $keywordfrom = $filter['keywordfrom'];
                $keywordto = $filter['keywordto'];
                $this->db->where( "order_date BETWEEN '$keywordfrom' AND '$keywordto'", NULL, FALSE );
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_book');
            }
            else
            {
            
            $this->db->where('order_date',$dates);
           
              }
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            
           // $this->db->group_by(array("book_name","book_auther"));
          
			 // 
            return $this->db->get('ci_issue')->result_array();
          

		}
	
		
	

	}

?>