<?php
	class Stream_model extends CI_Model{

		public function add_stream($data){
			$this->db->insert('ci_stream', $data);
			return true;
		}

		//---------------------------------------------------
		// get all student for server-side datatable processing (ajax based)
		public function get_all_stream(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_stream')->result_array();
		}


		//---------------------------------------------------
		// Get student detial by ID
		public function get_stream_by_id($id){
			$query = $this->db->get_where('ci_stream', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit student Record
		public function edit_stream($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_stream', $data);
			return true;
		}

		//---------------------------------------------------
		// Change student status
		//-----------------------------------------------------
		function change_status()
		{		
			//$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_stream');
		} 
		 

	}

?>