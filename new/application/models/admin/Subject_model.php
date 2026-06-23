<?php
	class subject_model extends CI_Model{

		public function add_subject($data){
			$this->db->insert('ci_subject', $data);
			return true;
		}

		//---------------------------------------------------
		// get all subject for server-side datatable processing (ajax based)
		public function get_all_subject(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_subject')->result_array();
		}


		//---------------------------------------------------
		// Get subject detial by ID
		public function get_subject_by_id($id){
			$query = $this->db->get_where('ci_subject', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit subject Record
		public function edit_subject($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_subject', $data);
			return true;
		}

		//---------------------------------------------------
		// Change subject status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_subject');
		} 
		 

	}

?>