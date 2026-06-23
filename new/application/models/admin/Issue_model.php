<?php
ini_set("display_errors",0);
	class Issue_model extends CI_Model{

		public function add_issue($data){
			$this->db->insert('ci_staffissue', $data);
			echo $this->db->last_query();
			//exit;
			return true;
		}
		
		public function return_issue($data){
			$this->db->update('ci_staffissue', $data);
			//echo $this->db->last_query();
			//exit;
			return true;
		}

		//---------------------------------------------------
		// get all shelf for server-side datatable processing (ajax based)
		public function get_all_issue(){
			$this->db->select('*');
			$this->db->order_by("id", "desc");
			$this->db->where('return_status',0);
			return $this->db->get('ci_staffissue')->result_array();
		}

   
   public function get_all_alldayreport($filter=''){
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
                 $book_status = $filter['book_status'];
                 if($book_status==1){
                  $this->db->where('return_status',$book_status);
                 }
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_issue');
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
	
   public function get_all_alldayreportstaff($filter=''){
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
                $book_status = $filter['book_status'];
                $this->db->where( "order_date BETWEEN '$keywordfrom' AND '$keywordto'", NULL, FALSE );
                //$this->db->set('barcode_image','');
                if($book_status==1){
                $this->db->where('return_status',$book_status);
                }
                //$this->db->update('ci_issue');
            }
            else
            {
            
            $this->db->where('order_date',$dates);
           
              }
            
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            
           // $this->db->group_by(array("book_name","book_auther"));
          
			 // 
            return $this->db->get('ci_staffissue')->result_array();
          

		}
		
		   
   public function get_all_studentyreport($filter=''){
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
                $sid = $filter['sid'];
                $cid = $filter['cid'];
                $student_id = $filter['student_id'];
                $this->db->where( "order_date BETWEEN '$keywordfrom' AND '$keywordto'", NULL, FALSE );
                 $book_status = $filter['book_status'];
                
                  $this->db->where('student_id',$student_id);
                if($book_status==1){
                  $this->db->where('return_status',$book_status);
                                  }
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_issue');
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
		
		 public function get_all_staffreport($filter=''){
       date_default_timezone_set('Asia/Kolkata');
                 $dates = date('Y-m-d');

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
		//	$this->db->select(' ci_account');
		  if($filter['keywordfrom'] && $filter['keywordto'] && $filter['dept_id']&& $filter['staff_id']){
                $keywordfrom = $filter['keywordfrom'];
                $keywordto = $filter['keywordto'];
                $this->db->where( "order_date BETWEEN '$keywordfrom' AND '$keywordto'", NULL, FALSE );
                 $book_status = $filter['book_status'];
                 $dept_id = $filter['dept_id'];
                 $staff_id = $filter['staff_id'];
                  $this->db->where('dept_id',$dept_id);
                  $this->db->where('staff_id',$staff_id);
                  $this->db->where('return_status',$book_status);
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_issue');
            }
            else
            {
            
            $this->db->where('order_date',$dates);
           
              }
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            
           // $this->db->group_by(array("book_name","book_auther"));
          
			 // 
            return $this->db->get('ci_staffissue')->result_array();
          

		}
			public function getReports($data = array()){
   	        $this->db->select("*");
		    $this->db->from("ci_student");
		
	
		if (!empty($data['barcode_no'])) {
			$this->db->where("barcode_no", $data['barcode_no']);
		}
	

        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
        
        $res = $this->db->get()->result_array();
       // echo $this->db->last_query();
        //exit;
        //exit;
        return $res;
       	}
       	
       	public function get_all_staffReturn(){
			$this->db->select('*');
		    $this->db->where('return_date !=',0);
			$this->db->where('return_status',1);
			$this->db->order_by("return_date", "desc");
		//	echo $this->db->last_query();
			//exit;
			return $this->db->get('ci_staffissue')->result_array();
		}

	}

?>