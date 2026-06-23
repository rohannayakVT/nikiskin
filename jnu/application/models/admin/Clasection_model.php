<?php
	class Clasection_model extends CI_Model{

		public function add_clasection($data){
			$this->db->insert('ci_clasection', $data);
			return true;
		}

		//---------------------------------------------------
		// get all student for server-side datatable processing (ajax based)
		  public function get_all_clasection(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_clasection')->result_array();
		}


		//---------------------------------------------------
		// Get student detial by ID
		public function get_clasection_by_id($id){
			$query = $this->db->get_where('ci_clasection', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit student Record
		public function edit_clasection($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_clasection', $data);
			return true;
		}

		//---------------------------------------------------
		// Change student status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_clasection');
		} 
		 

	}

?>