<?php
	class bookstatus_model extends CI_Model{

		public function add_bookstatus($data){
			$this->db->insert('ci_bookstatus', $data);
			return true;
		}

		//---------------------------------------------------
		// get all bookstatus for server-side datatable processing (ajax based)
		public function get_all_bookstatus(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_bookstatus')->result_array();
		}


		//---------------------------------------------------
		// Get bookstatus detial by ID
		public function get_bookstatus_by_id($id){
			$query = $this->db->get_where('ci_bookstatus', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit bookstatus Record
		public function edit_bookstatus($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_bookstatus', $data);
			return true;
		}

		//---------------------------------------------------
		// Change bookstatus status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_bookstatus');
		} 
		 

	}

?>