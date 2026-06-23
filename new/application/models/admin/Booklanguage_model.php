<?php
	class booklanguage_model extends CI_Model{

		public function add_booklanguage($data){
			$this->db->insert('ci_booklanguage', $data);
			return true;
		}

		//---------------------------------------------------
		// get all booklanguage for server-side datatable processing (ajax based)
		public function get_all_booklanguage(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_booklanguage')->result_array();
		}


		//---------------------------------------------------
		// Get booklanguage detial by ID
		public function get_booklanguage_by_id($id){
			$query = $this->db->get_where('ci_booklanguage', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit booklanguage Record
		public function edit_booklanguage($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_booklanguage', $data);
			return true;
		}

		//---------------------------------------------------
		// Change booklanguage status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_booklanguage');
		} 
		 

	}

?>