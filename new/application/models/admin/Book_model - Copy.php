<?php
	class Book_model extends CI_Model{
		
	 

		public function add_book($data){
			$this->db->insert('ci_book', $data);
			return true;
		}

		//---------------------------------------------------
		// get all book for server-side datatable processing (ajax based)	
		public function get_all_book(){
			$this->db->select('*');
			$this->db->where('is_admin',0);
			return $this->db->get('ci_book')->result_array();
		}


		//---------------------------------------------------
		// Get book detial by ID
		public function get_book_by_id($id){
			$query = $this->db->get_where('ci_book', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit book Record
		public function edit_book($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_book', $data);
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
        return $query->result_array();
    }
	
	public function deduct($id){
		
		$this->db->set('book_copies','book_copies-1',FALSE);
		$this->db->where('id','$id');
		$this->db->update('ci_book');
		
		
		
	}
	
	   public function get_current_page($limit, $start) {
        $this->db->limit($limit, $start);
        $query = $this->db->get('ci_book');
        $rows = $query->result();
		
        if ($query->num_rows() > 0) {
            foreach ($rows as $row) {
                $data[] = $row;
            }
             
            return $data;
        }
 
        return false;
    }
     
    public function get_total() {
        return $this->db->count_all('ci_book');
    }
	}

?>

 
