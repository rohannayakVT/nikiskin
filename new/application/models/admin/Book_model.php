<?php
 ini_set("display_errors",0);
	class Book_model extends CI_Model{
		
	 

		public function add_book($data){
			$this->db->insert('ci_book', $data);
			//echo $this->db->last_query();
			//exit;
			return true;
		}

		//---------------------------------------------------
		// get all book for server-side datatable processing (ajax based)	
		public function get_all_book($filter=''){

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
			$this->db->select(' count(book_copies) as totalCopies');
            
           // $this->db->where('is_admin',0);
           
            if($filter['keywordfrom'] && $filter['keywordto']){
                $keywordfrom = $filter['keywordfrom'];
                $keywordto = $filter['keywordto'];
                $this->db->where( "id BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                 //print_r($this->db->last_query());
          
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_book');
                
            }
                 
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            
            $this->db->group_by(array("id"));
            
            $this->db->order_by('id', 'ASC');
        
		
            return $this->db->get('ci_book')->result_array();
            
           

		}
		
			//---------------------------------------------------
		// get all book for category datatable processing (ajax based)	
		public function get_all_catbook($filter=''){

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
			$this->db->select(' count(book_copies) as totalCopies');
            
           // $this->db->where('is_admin',0);
           
            if($filter['keywordfrom'] && $filter['keywordto']){
                $keywordfrom = $filter['keywordfrom'];
                $keywordto = $filter['keywordto'];
                 $bookType = $filter['book_type'];
                $this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                 //print_r($this->db->last_query());
                // exit;
          
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_book');
                
            }
                 
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            
            $this->db->group_by(array("id"));
            
            $this->db->order_by('book_accs_no', 'asc');
        
		
            return $this->db->get('ci_book')->result_array();
            
           

		}
		
			//---------------------------------------------------
		// get all book for server-side datatable processing (ajax based)	
		public function get_all_barcode($filter=''){
		    
		    	   $this->db->select('*');

                  $this->db->where('id', $id);
                  $this->db->delete('ci_book');
             
           

		}
		public function get_all_bookaccs($filter=''){

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
			$this->db->select(' book_name');
            
            $this->db->where('is_admin',0);
           

            if($filter['keywordfrom'] ){
                $keywordfrom = $filter['keywordfrom'];
                 $this->db->where( "book_accs", $keywordfrom);
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_book');
                
            }
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            $this->db->order_by("id", "asc");
           
          echo ($this->db->last_query());  
          
			
            return $this->db->get('ci_book')->result_array();
        

		}
		
		
		public function get_all_directbook($filter=''){

			$this->db->select('*');
		//	$this->db->group_by('book_auther');
		
		//SELECT `book_name`,`book_pub`,`book_accs`,`book_isbn`, count(`book_copies`) as totalCopies FROM `ci_book` 
		//WHERE `book_name` LIKE '%MODERN SHORT STORIES%' GROUP BY `book_name`,`book_pub` 
			
			$this->db->select(' book_name');
            
            $this->db->where('is_admin',0);
           

            if($filter['keywordfrom'] && $filter['book_type']){
                $keywordfrom = $filter['keywordfrom'];
                $book_type = $filter['book_type'];
                $this->db->where( "book_accs_no",$keywordfrom );
                $this->db->where( "book_type", $book_type);
                //$this->db->set('barcode_image','');
                //$this->db->where( "book_accs BETWEEN $keywordfrom AND $keywordto", NULL, FALSE );
                //$this->db->update('ci_book');
                
            }
            $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
            $this->db->order_by("book_accs_no", "asc");
           
          // print_r($this->db->last_query());  
          
			
            return $this->db->get('ci_book')->result_array();
        

		}
			public function insert_book($keyWord,$keyWord1)
        {
            //echo $keyWord;
        
            $tablName = "ci_book";
            $tablName2 = "book_studentissue";
            $tablName3 = "ci_student";
            $tablName4 = "st_studentissue";
            
        $query = $this->db->query("SELECT * FROM ci_book where book_accs ='$keyWord'");
        $sub = $query->row_array();
          $bookaccs = $sub['book_accs']; 
        
           $query1 = $this->db->query("SELECT * FROM ci_student where roll_no ='$keyWord1'");
        $subr = $query1->row_array();
        
        $st_id = $subr['id'];
             //exit;
        $results = $this->book_model->record_exist($tablName,'book_accs', $keyWord);
        $accno = $sub['book_accs'];
        $book_id = $sub['id'];
        
        $results_aff = $this->book_model->record_exists($tablName2,'book_accs', $accno);
        
        $student_aff = $this->book_model->record_exists($tablName3,'roll_no', $keyWord1);
        $student_barcode = $this->book_model->record_exists($tablName4,'barcode_no', $keyWord1);
        
         //echo $this->db->last_query(); 
        if($bookaccs and $results>0 and $results_aff==0)
        {
           $sql = "INSERT INTO book_studentissue (book_accs,book_id) VALUES ('$accno','$book_id')";
           $query  =   $this->db->query($sql);
          // echo $this->db->last_query(); 
        }
        
        if($student_aff>0 and $student_barcode==0)
        {
            $sql2 = "INSERT INTO st_studentissue (barcode_no,st_id) VALUES ('$keyWord1','$st_id')";
          $query  =   $this->db->query($sql2);
        }
         //exit;
         
      	  
        //echo $this->db->last_query();
      
		
	    
        }
        
           	public function inserts_book($keywords)
        {
              $dataa = $this->db
     ->query("SELECT * from  ci_book where book_accs='$keywords' ")
     ->row();
          $book_id = $dataa->id;    
        echo  $book_remain = $dataa->book_remain;  
               $data = $this->db
     ->query("SELECT * from  book_staffissue where book_accs='$keywords'")
     ->row();
    
      // echo  $this->db->last_query();
     
     $book_ac = $data->book_accs;
    

	  if(!$book_ac and $keywords and $book_remain!='0') {
            $sql = "INSERT INTO book_staffissue (book_accs,book_id) VALUES ('$keywords','$book_id')";
          $query  =   $this->db->query($sql);
         // echo ($this->db->last_query());
        return true;
        
	  }    
	    
        }
				//---------------------------------------------------
		// get all book for server-side datatable processing (ajax based)	
		public function get_all_selectedbook($nchk){
		  // print_r($ncks);
		   //$this->db->where_in('id',array_map('stripslashes',$ncks)); 
		    $this->db->where_in('book_accs', "'$nchk'" , FALSE);
            $query = $this->db->get('ci_book');
         // $this->db->last_query();    
		   //exit;
           return $query->result();
		}


		//---------------------------------------------------
		// Get book detial by ID
		public function get_book_by_id($id){
			$query = $this->db->get_where('ci_book', array('id' => $id));
			return $result = $query->row_array();
		}
			// Edit book Record
		public function edit_book($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_book', $data);
			return true;
		}

		//---------------------------------------------------
		// Edit book Record
		public function edit_books($data, $id,$bookName,$bookSubject,$bookIsbn,$bookAuther){
		//	$this->db->where('id', $id);
			$this->db->where('book_name', $bookName);
			$this->db->where('book_subject', $bookSubject);
			$this->db->where('book_isbn', $bookIsbn);
			$this->db->where('book_auther', $bookAuther);
			$this->db->update('ci_book', $data);
			//echo $this->db->last_query();
		//	exit;
			return true;
		}

		//---------------------------------------------------
		// Change book status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_book');
		} 
		
		public function search($keyword)
        {
            $this->db->where('book_accs',$keyword);
            $query  =   $this->db->get('ci_book');
            //print_r($this->db->last_query()); 
            //exit;
            return $query->result_array();
        }
	
	public function deduct($id){
		
		$this->db->set('book_copies','book_copies-1',FALSE);
		$this->db->where('id','$id');
		$this->db->update('ci_book');
		
		
		
	}
	
	
	
	function getBooks($postData=null){

      $response = array();

      ## Read value
      $draw = $postData['draw'];
      $start = $postData['start'];
      $rowperpage = $postData['length']; // Rows display per page
      $columnIndex = $postData['order'][0]['column']; // Column index
      $columnName = $postData['columns'][$columnIndex]['data']; // Column name
      $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
      $searchValue = $postData['search']['value']; // Search value

      ## Search 
      $searchQuery = "";
      if($searchValue != ''){
          $searchQuery = " (book_name like '%".$searchValue."%' or 
                book_accs like '%".$searchValue."%' or 
                book_isbn like'%".$searchValue."%' or book_auther like'%".$searchValue."%' or 
                book_subject like'%".$searchValue."%' or 
                book_copies like'%".$searchValue."%') ";
        }


      ## Total number of records without filtering
      $this->db->select('count(*) as allcount');
      $records = $this->db->get('ci_book')->result();
      $totalRecords = $records[0]->allcount;

      ## Total number of record with filtering
      $this->db->select('count(*) as allcount');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $records = $this->db->get('ci_book')->result();
      $totalRecordwithFilter = $records[0]->allcount;

      
      
      	 //print_r($this->db->last_query()); exit;
      	
      	
      $this->db->select('*, sum(book_copies) as totalCopies,sum(book_remain) as remainCopies,id, GROUP_CONCAT(book_accs SEPARATOR ",") AS book_accs');
      //$this->db->select('*, book_accs');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $this->db->order_by($columnName, $columnSortOrder);
      $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
      $this->db->group_by(array("book_name","book_auther"));
      $this->db->limit($rowperpage, $start);
      $records = $this->db->get('ci_book')->result(); 
      
    
    	  
    //print_r($this->db->last_query()); exit;
      $data = array();
   $count = $this->uri->segment(4,0);
      foreach($records as $record )
      {
        ++$count;
        	  $barcode=$record->book_accs;
		  // Update Button
     $updateButton = '<a   href="'.base_url('admin/book/edit/'.$record->id).'"><button class="update btn btn-sm btn-warning">EDIT</button></a>';
	 $printButton = '<a   href="'.base_url('admin/book/edit/'.$record->id).'"><button class="btn btn-primary hidden-print">PRINT</button></a>';

     // Delete Button
     $deleteButton = '<a href="'.base_url('admin/book/delete/'.$record->id).'"><button class="delete btn btn-sm btn-danger"  onclick="return confirm(\'Do you want to delete ?\')">DELETE</button></a>';
	 $barcodeimage = '<img src="'.base_url('barcodes/'.$barcode.'.png').'">';

     $action = $updateButton." ".$deleteButton." ".$printButton;
     $id=$record->id;
     $book_name=$record->book_name;
     $book_auther=$record->book_auther;
     
     
       
          
           
          $data[] = array( 
		      "id"=>$count,
			  //"barcode_image"=>$barcodeimage,
              "book_name"=>$record->book_name,
              "book_accs"=>$record->book_accs,
              "book_subject"=>($record->book_subject),
			  "book_copies"=>$record->totalCopies,
			  "book_remain"=>$record->remainCopies,
              "book_auther"=>$record->book_auther,
			  "action" => $action,
			
             
          ); 
      }
     

      ## Response
      $response = array(
          "draw" => intval($draw),
          "iTotalRecords" => $totalRecords,
          "iTotalDisplayRecords" => $totalRecordwithFilter,
          "aaData" => $data
      );

      return $response; 
  }
  //for all book
  function getallBooks($postData=null){

      $response = array();

      ## Read value
      $draw = $postData['draw'];
      $start = $postData['start'];
      $rowperpage = $postData['length']; // Rows display per page
      $columnIndex = $postData['order'][0]['column']; // Column index
      $columnName = $postData['columns'][$columnIndex]['data']; // Column name
      $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
      $searchValue = $postData['search']['value']; // Search value

      ## Search 
      $searchQuery = "";
      if($searchValue != ''){
          $searchQuery = " (book_name like '%".$searchValue."%' or 
                book_accs like '".$searchValue."%' or 
                book_isbn like'%".$searchValue."%' or book_auther like'%".$searchValue."%' or book_subject like'%".$searchValue."%' or book_copies like'%".$searchValue."%') ";
    }


      ## Total number of records without filtering
      $this->db->select('count(*) as allcount');
      $records = $this->db->get('ci_book')->result();
      $totalRecords = $records[0]->allcount;

      ## Total number of record with filtering
      $this->db->select('count(*) as allcount');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $records = $this->db->get('ci_book')->result();
      $totalRecordwithFilter = $records[0]->allcount;

      
      ## Fetch records
      $this->db->select('*');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $this->db->order_by($columnName, $columnSortOrder);
     // $this->db->group_by('book_name','book_auther','book_subject');
	
      $this->db->limit($rowperpage, $start);
      $records = $this->db->get('ci_book')->result();
     
    	 
       //print_r($this->db->last_query());    
         //exit;
     $no = $this->uri->segment(4,0);;
      $data = array();
       
      foreach($records as  $record ){
		  $barcode=$record->book_accs;
	
		  // Update Button
		 // 
	
     $updateButton = '<a class="update btn btn-sm btn-warning"    href="'.base_url('admin/book/edit/'.$record->id).'"> <i class="fa fa-pencil-square-o"></i></a>';
	 $viewbutton = '<a title="View" class="view btn btn-sm btn-info" href="'.base_url('admin/book/view/'.$record->id).'"> <i class="fa fa-eye"></i></a>';

     // Delete Button
     $deleteButton = '<a class="delete btn btn-sm btn-danger" href="'.base_url('admin/book/delete/'.$record->id).'"><i class="fa fa-trash-o"></i></a>';
	 $barcodeimage = '<img class="img-thumbnail" src="'.base_url('barcodes/'.$barcode.'.png').'">';

     
      $exp_arr=explode(',',$record->book_accs); # convert ARG_1 string value into array
    
	    $slcheck = '<input type="checkbox" name="checked_id[]" class="checkbox" value="'.$record->id.'" />';
	   
	
       $action = $updateButton." ".$viewbutton." ".$slcheck;
	 if($record->barcode_image)
     {
         $photo=$barcodeimage;
     }
    else
    {
      $photo='<img src="/cms/assets/img/no_barcode.png
" class="img-thumbnail" height="50" width="50">';   
    }
	
          $data[] = array( 
			  "barcode_image"=>$photo,
              "book_name"=>$record->book_name,
              "book_accs"=>$record->book_accs,
              "book_subject"=>($record->book_subject),
              "book_auther"=>$record->book_auther,
			  "action" => $action,
			
             
          ); 
          
      }

      ## Response
      $response = array(
          "draw" => intval($draw),
          "iTotalRecords" => $totalRecords,
          "iTotalDisplayRecords" => $totalRecordwithFilter,
          "aaData" => $data
      );

      return $response; 
  }
  
  
    function getallchecBooks($postData=null){

      $response = array();

      ## Read value
      $draw = $postData['draw'];
      $start = $postData['start'];
      $rowperpage = $postData['length']; // Rows display per page
      $columnIndex = $postData['order'][0]['column']; // Column index
      $columnName = $postData['columns'][$columnIndex]['data']; // Column name
      $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
      $searchValue = $postData['search']['value']; // Search value

      ## Search 
      $searchQuery = "";
      if($searchValue != ''){
          $searchQuery = " (book_name like '%".$searchValue."%' or 
                book_accs like '".$searchValue."%' or 
                book_isbn like'%".$searchValue."%' or book_auther like'%".$searchValue."%' or book_subject like'%".$searchValue."%' or book_copies like'%".$searchValue."%') ";
    }


      ## Total number of records without filtering
      $this->db->select('count(*) as allcount');
      $records = $this->db->get('ci_book')->result();
      $totalRecords = $records[0]->allcount;

      ## Total number of record with filtering
      $this->db->select('count(*) as allcount');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $records = $this->db->get('ci_book')->result();
      $totalRecordwithFilter = $records[0]->allcount;

      
      ## Fetch records
      $this->db->select('*');
      if($searchQuery != '')
      $this->db->where($searchQuery);
      $this->db->order_by($columnName, $columnSortOrder);
     // $this->db->group_by('book_name','book_auther','book_subject');
	
      $this->db->limit($rowperpage, $start);
      $records = $this->db->get('ci_book')->result();
     
    	 
       //print_r($this->db->last_query());    
         //exit;
      $i=0;
      $data = array();

      foreach($records as $record ){
		  $barcode=$record->book_accs;
		  // Update Button
     
	 $barcodeimage = '<img src="'.base_url('barcodes/'.$barcode.'.png').'">';
     $slcheck = '<input type="checkbox" name="checkbox_value[]"     value="'.$record->book_accs.'"   />';
	$check = '<input name="select_all" value="1" type="checkbox">';

	
	
          $data[] = array( 
              //"checkbox" => $check,
		      "id"=>$slcheck." ".$record->book_accs,
			  "barcode_image"=>$barcodeimage,
              "book_name"=>$record->book_name,
              "book_accs"=>$record->book_accs,
              "book_subject"=>($record->book_subject),
              "book_auther"=>$record->book_auther
		
			
             
          ); 
      }

      ## Response
      $response = array(
          "draw" => intval($draw),
          "iTotalRecords" => $totalRecords,
          "iTotalDisplayRecords" => $totalRecordwithFilter,
          "aaData" => $data
      );

      return $response; 
  }
  public function selectprint(){
    $this->db->select('book_accs');
    $q=$this->db->get('ci_book');
    return $q->result();
}

public function librarybooklist(){
    
    
        $this->book_subject = $this->input->get('book_subject', TRUE);
         $book_subject=$this->book_subject;
		$this->db->select('*');
		$this->db->from('ci_book');
		$this->db->where("book_subject",$book_subject);
		$query = $this->db->get();
		 //echo $this->db->last_query();
		return $query->result();
	}
	  public function record_exist($tbl,$fld_name1,$fld_val1) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);
        $this->db->where("$fld_name1 = ", $fld_val1);
      $this->db->where("book_remain > ", 0);
        if (!empty($userId)) {
            $this->db->where($cond, $userId);
        }
        $this->db->limit(1);

        $query = $this->db->get();
	//echo $this->db->last_query(); 
	//exit;
        $row_cnt = $query->num_rows();
        return $row_cnt;
    }
    
     public function record_exists($tbl,$fld_name1,$fld_val1) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);
        $this->db->where("$fld_name1 = ", $fld_val1);
        if (!empty($userId)) {
            $this->db->where($cond, $userId);
        }
        $this->db->limit(1);

        $query = $this->db->get();
	//echo $this->db->last_query(); 
	//exit;
        $row_cnt = $query->num_rows();
        return $row_cnt;
    }


   function userDetail($tbl, $fieldName, $fieldVal) {
        $data = array();
        $this->db->select('*');
        $this->db->from($tbl);		
        $this->db->where("$fieldName = ", $fieldVal);		
        $this->db->limit(1);

        $query = $this->db->get();
		//echo $this->db->last_query();
        if ($query->num_rows() > 0) {
            $data = $query->row_array();
        }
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
    
    	public function insert_readingbook($keyWord,$keyWord1)
        {
            //echo $keyWord;
        
            $tablName = "ci_book";
            $tablName2 = "book_studentissue";
            $tablName3 = "ci_student";
            $tablName4 = "st_studentissue";
            
        $query = $this->db->query("SELECT * FROM ci_book where book_accs ='$keyWord'");
        $sub = $query->row_array();
          $bookaccs = $sub['book_accs']; 
        
           $query1 = $this->db->query("SELECT * FROM ci_student where roll_no ='$keyWord1'");
        $subr = $query1->row_array();
        
        $st_id = $subr['id'];
             //exit;
        $results = $this->book_model->record_exist($tablName,'book_accs', $keyWord);
        $accno = $sub['book_accs'];
        $book_id = $sub['id'];
        
        $results_aff = $this->book_model->record_exists($tablName2,'book_accs', $accno);
        
        $student_aff = $this->book_model->record_exists($tablName3,'roll_no', $keyWord1);
        $student_barcode = $this->book_model->record_exists($tablName4,'barcode_no', $keyWord1);
        
         //echo $this->db->last_query(); 
        if($bookaccs and $results>0 and $results_aff==0)
        {
           $sql = "INSERT INTO book_studentissue (book_accs,book_id) VALUES ('$accno','$book_id')";
           $query  =   $this->db->query($sql);
          // echo $this->db->last_query(); 
        }
        
        if($student_aff>0 and $student_barcode==0)
        {
            $sql2 = "INSERT INTO st_studentissue (barcode_no,st_id) VALUES ('$keyWord1','$st_id')";
          $query  =   $this->db->query($sql2);
        }
         //exit;
         
      	  
        //echo $this->db->last_query();
      
		
	    
        }
    
 
   public function delete($id){
      // echo "hi";
      // exit;
        if(is_array($id)){
            $this->db->where_in('id', $id);
        }else{
            $this->db->where('id', $id);
        }
        $delete = $this->db->delete('ci_book');
        return $delete?true:false;
    }

}
?>


<?php /*?><link href="../../assets/style.css" rel="stylesheet" type="text/css" />
<script src="../../vendor/jquery/jquery-3.2.1.min.js" type="text/javascript"></script>
<script src="../../assets/ajax-handler.js" type="text/javascript"></script>
<script src="../../assets/ajax-handler2.js" type="text/javascript"></script><?php */?>