<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Executive extends MY_Controller {

    public function __construct() {
        parent::__construct();
        auth_check();
        $this->rbac->check_module_access();

        $this->load->model('admin/admin_model', 'admin');
    }

    /* ===============================
       PRESIDENT LIST
    =============================== */
    public function president()
    {
        $data['title'] = 'President';
        $this->load->view('admin/includes/_header');
        $this->load->view('admin/executive/president_list', $data);
        $this->load->view('admin/includes/_footer');
    }

    /* ===============================
       DATATABLE JSON
    =============================== */
    public function datatable_json_president()
    {
        $rows = $this->db->order_by('created_at','DESC')->get('president')->result_array();
        $data = [];

        foreach ($rows as $row) {

            $photo = $row['photo']
                ? '<img src="'.base_url($row['photo']).'" width="50">'
                : '';

            $action = '
            <div class="dropdown">
                <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                    <i class="fa fa-ellipsis-h"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">

                    <a class="dropdown-item"
                       href="javascript:void(0)"
                       onclick="edit_president('.$row['id'].')">
                        <i class="fa fa-edit text-primary"></i> Edit
                    </a>

                    <a class="dropdown-item text-danger"
                       href="'.base_url("admin/executive/delete_president/".$row['id']).'"
                       onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>

                </div>
            </div>';

            $data[] = [
                0,
                $photo,
                $row['title'],
                $row['designation'],
                $row['created_at'],
                $action
            ];
        }

        echo json_encode(['data' => $data]);
    }

    /* ===============================
       ADD FORM (POPUP)
    =============================== */
    public function president_form()
    {
        $this->load->view('admin/executive/add_president');
    }

    public function add_president()
    {
        if ($this->input->post()) {

            $data = [
                'title'       => $this->input->post('title'),
                'designation' => $this->input->post('designation'),
                'photo'       => $this->upload_president_photo(),
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->insert('president', $data);
            $this->session->set_flashdata('success','President added successfully!');
            redirect('admin/executive/president');
        }
    }

    /* ===============================
       EDIT FORM (POPUP)
    =============================== */
    public function edit_president()
    {
        $id = $this->input->post('id');
        $data['president'] = $this->db->get_where('president', ['id' => $id])->row_array();
        $this->load->view('admin/executive/edit_president', $data);
    }

    public function update_president()
    {
        $id = $this->input->post('id');

        $data = [
            'title'       => $this->input->post('title'),
            'designation' => $this->input->post('designation')
        ];

        if (!empty($_FILES['photo']['name'])) {
            $photo = $this->upload_president_photo();
            if ($photo != '') {
                $data['photo'] = $photo;
            }
        }

        $this->db->where('id', $id)->update('president', $data);
        $this->session->set_flashdata('success','President updated successfully!');
        redirect('admin/executive/president');
    }

    /* ===============================
       DELETE
    =============================== */
    public function delete_president($id)
    {
        $this->db->delete('president', ['id' => $id]);
        $this->session->set_flashdata('success','President deleted successfully!');
        redirect('admin/executive/president');
    }

    /* ===============================
       IMAGE UPLOAD
    =============================== */
    private function upload_president_photo()
    {
        if (!empty($_FILES['photo']['name'])) {

            $config['upload_path']   = FCPATH . 'uploads/images/president/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name']  = true;
            $config['max_size']      = 2048;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $file = $this->upload->data();
                return 'uploads/images/president/' . $file['file_name'];
            }
        }
        return '';
    }

   /* ================================
       SECRETARIES LIST PAGE
    ================================= */
    public function secretaries()
    {
        $data['title'] = 'Secretaries';

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/executive/secretaries_list');
        $this->load->view('admin/includes/_footer');
    }

    /* ================================
       DATATABLE JSON
    ================================= */
    public function datatable_json_secretaries()
    {
        $rows = $this->db
            ->order_by('created_at', 'DESC')
            ->get('secretaries')
            ->result_array();

        $data = [];

        foreach ($rows as $row) {

            $photo = $row['photo']
                ? '<img src="'.base_url($row['photo']).'" width="50">'
                : '';

            $action = '
            <div class="dropdown">
                <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                    <i class="fa fa-ellipsis-h"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">

                    <a class="dropdown-item"
                       href="javascript:void(0)"
                       onclick="edit_secretary('.$row['id'].')">
                        <i class="fa fa-edit text-primary"></i> Edit
                    </a>

                    <a class="dropdown-item text-danger"
                       href="'.base_url('admin/executive/delete_secretary/'.$row['id']).'"
                       onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>

                </div>
            </div>';

            $data[] = [
                $row['id'],
                $photo,
                $row['title'],
                $row['designation'],
                date('d-m-Y', strtotime($row['created_at'])),
                $action
            ];
        }

        echo json_encode(['data' => $data]);
    }

    /* ================================
       ADD FORM (MODAL)
    ================================= */
    public function secretary_form()
    {
        $this->load->view('admin/executive/add_secretary');
    }

    /* ================================
       INSERT
    ================================= */
    public function add_secretary()
    {
        if ($this->input->post()) {

            $data = [
                'title'       => $this->input->post('title', true),
                'designation' => $this->input->post('designation', true),
                'photo'       => $this->upload_secretary_photo(),
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->insert('secretaries', $data);

            $this->session->set_flashdata('success', 'Secretary added successfully!');
            redirect('admin/executive/secretaries');
        }
    }

    /* ================================
       EDIT (AJAX)
    ================================= */
    public function edit_secretary()
    {
        $id = $this->input->post('id');

        $data['secretary'] = $this->db
            ->get_where('secretaries', ['id' => $id])
            ->row_array();

        $this->load->view('admin/executive/edit_secretary', $data);
    }

    /* ================================
       UPDATE
    ================================= */
    public function update_secretary()
    {
        $id = $this->input->post('id');

        $data = [
            'title'       => $this->input->post('title', true),
            'designation' => $this->input->post('designation', true)
        ];

        if (!empty($_FILES['photo']['name'])) {
            $photo = $this->upload_secretary_photo();
            if ($photo) {
                $data['photo'] = $photo;
            }
        }

        $this->db->where('id', $id)->update('secretaries', $data);

        $this->session->set_flashdata('success', 'Secretary updated successfully!');
        redirect('admin/executive/secretaries');
    }

    /* ================================
       DELETE
    ================================= */
    public function delete_secretary($id)
    {
        $this->db->delete('secretaries', ['id' => $id]);

        $this->session->set_flashdata('success', 'Secretary deleted successfully!');
        redirect('admin/executive/secretaries');
    }

    /* ================================
       PHOTO UPLOAD
    ================================= */
    private function upload_secretary_photo()
    {
        if (!empty($_FILES['photo']['name'])) {

            $path = FCPATH.'uploads/images/secretaries/';

            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            $config = [
                'upload_path'   => $path,
                'allowed_types' => 'jpg|jpeg|png',
                'encrypt_name'  => true,
                'max_size'      => 2048
            ];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('photo')) {
                $file = $this->upload->data();
                return 'uploads/images/secretaries/'.$file['file_name'];
            }
        }
        return '';
    }
/* ===============================
       COMMITTEE LIST
    =============================== */
    public function committee()
    {
        $data['title'] = 'Committee';
        $this->load->view('admin/includes/_header');
        $this->load->view('admin/executive/committee_list', $data);
        $this->load->view('admin/includes/_footer');
    }

    /* ===============================
       DATATABLE JSON
    =============================== */
    public function datatable_json_committee()
    {
        $rows = $this->db->order_by('created_at', 'DESC')
                         ->get('committee')
                         ->result_array();

        $data = [];

        foreach ($rows as $row) {

            $photo = ($row['photo'])
                ? '<img src="'.base_url($row['photo']).'" width="50">'
                : '';

            $action = '
            <div class="dropdown">
                <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                    <i class="fa fa-ellipsis-h"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">

                    <a class="dropdown-item"
                       href="javascript:void(0)"
                       onclick="edit_committee('.$row['id'].')">
                        <i class="fa fa-edit text-primary"></i> Edit
                    </a>

                    <a class="dropdown-item text-danger"
                       href="'.base_url('admin/executive/delete_committee/'.$row['id']).'"
                       onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>

                </div>
            </div>';

            $data[] = [
                0,
                $photo,
                $row['title'],
                $row['designation'],
                $row['created_at'],
                $action
            ];
        }

        echo json_encode(['data' => $data]);
    }

    /* ===============================
       ADD FORM
    =============================== */
    public function committee_form()
    {
        $this->load->view('admin/executive/add_committee');
    }

    public function add_committee()
    {
        if ($this->input->post()) {

            $data = [
                'title'       => $this->input->post('title'),
                'designation' => $this->input->post('designation'),
                'photo'       => $this->upload_committee_photo(),
                'created_at'  => date('Y-m-d H:i:s')
            ];

            $this->db->insert('committee', $data);
            $this->session->set_flashdata('success', 'Committee member added successfully!');
            redirect('admin/executive/committee');
        }
    }

    /* ===============================
       EDIT
    =============================== */
    public function edit_committee()
    {
        $id = $this->input->post('id');

        $data['committee'] = $this->db
            ->get_where('committee', ['id' => $id])
            ->row_array();

        $this->load->view('admin/executive/edit_committee', $data);
    }

    public function update_committee()
    {
        $id = $this->input->post('id');

        $data = [
            'title'       => $this->input->post('title'),
            'designation' => $this->input->post('designation')
        ];

        if (!empty($_FILES['photo']['name'])) {
            $photo = $this->upload_committee_photo();
            if ($photo != '') {
                $data['photo'] = $photo;
            }
        }

        $this->db->where('id', $id)->update('committee', $data);
        $this->session->set_flashdata('success', 'Committee member updated successfully!');
        redirect('admin/executive/committee');
    }

    /* ===============================
       DELETE
    =============================== */
    public function delete_committee($id)
    {
        $this->db->delete('committee', ['id' => $id]);
        $this->session->set_flashdata('success', 'Committee member deleted successfully!');
        redirect('admin/executive/committee');
    }

    /* ===============================
       IMAGE UPLOAD
    =============================== */
    private function upload_committee_photo()
    {
        if (!empty($_FILES['photo']['name'])) {

            $config['upload_path']   = FCPATH.'uploads/images/committee/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['encrypt_name']  = true;
            $config['max_size']      = 2048;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('photo')) {
                $file = $this->upload->data();
                return 'uploads/images/committee/'.$file['file_name'];
            }
        }
        return '';
    }

}
