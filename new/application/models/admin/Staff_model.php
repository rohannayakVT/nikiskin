<?php
	class Staff_model extends CI_Model{

		public function add_staff($data){
			$this->db->insert('ci_staff', $data);
			return true;
		}

		//---------------------------------------------------
		// get all staff for server-side datatable processing (ajax based)
		public function get_all_staff(){
			$this->db->select('*');
			$this->db->where('is_admin',0);
			return $this->db->get('ci_staff')->result_array();
		}


		//---------------------------------------------------
		// Get staff detial by ID
		public function get_staff_by_id($id){
			$query = $this->db->get_where('ci_staff', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit staff Record
		public function edit_staff($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_staff', $data);
			return true;
		}

		//---------------------------------------------------
		// Change staff status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_staff');
		} 

	}

?>