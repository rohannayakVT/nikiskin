<?php
	class Shelf_model extends CI_Model{

		public function add_shelf($data){
			$this->db->insert('ci_shelf', $data);
			return true;
		}

		//---------------------------------------------------
		// get all shelf for server-side datatable processing (ajax based)
		public function get_all_shelf(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_shelf')->result_array();
		}


		//---------------------------------------------------
		// Get shelf detial by ID
		public function get_shelf_by_id($id){
			$query = $this->db->get_where('ci_shelf', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit shelf Record
		public function edit_shelf($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_shelf', $data);
			return true;
		}

		//---------------------------------------------------
		// Change shelf status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_shelf');
		} 
		 

	}

?>