<?php
	class department_model extends CI_Model{

		public function add_department($data){
			$this->db->insert('ci_department', $data);
			return true;
		}

		//---------------------------------------------------
		// get all department for server-side datatable processing (ajax based)
		public function get_all_department(){
			$this->db->select('*');
			//$this->db->where('is_admin',0);
			return $this->db->get('ci_department')->result_array();
		}


		//---------------------------------------------------
		// Get department detial by ID
		public function get_department_by_id($id){
			$query = $this->db->get_where('ci_department', array('id' => $id));
			return $result = $query->row_array();
		}

		//---------------------------------------------------
		// Edit department Record
		public function edit_department($data, $id){
			$this->db->where('id', $id);
			$this->db->update('ci_department', $data);
			return true;
		}

		//---------------------------------------------------
		// Change department status
		//-----------------------------------------------------
		function change_status()
		{		
			$this->db->set('is_active', $this->input->post('status'));
			$this->db->where('id', $this->input->post('id'));
			$this->db->update('ci_department');
		} 
		 

	}

?>