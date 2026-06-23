<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_jnu extends MY_Controller {

    public function __construct() {
        parent::__construct();
        auth_check(); 
        $this->rbac->check_module_access();

        $this->load->model('admin/admin_model', 'admin');
    }

    /* ===============================
       ABOUT US PAGE
    =============================== */
    public function about_us()
    {
        $data['title'] = 'About JNU & AAJO';
        $data['about'] = $this->db->get('about_us')->row_array(); // Fetch first row

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/about_jnu/about_us_list', $data);
        $this->load->view('admin/includes/_footer');
    }

    /* ===============================
       DATATABLE JSON FOR ADMIN
    =============================== */
    public function datatable_json()
    {
        $rows = $this->db->order_by('created_at', 'DESC')->get('about_us')->result_array();
        $data = [];

        foreach($rows as $row)
        {
            $photo1 = $row['photo'] ? '<img src="'.base_url($row['photo']).'" width="50">' : '';
            $photo2 = $row['photo1'] ? '<img src="'.base_url($row['photo1']).'" width="50">' : '';

            $action = '
            <div class="dropdown">
                <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                    <i class="fa fa-ellipsis-h"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right">

                    <a class="dropdown-item" href="javascript:void(0)" 
                       onclick="edit_about_us('.$row['id'].')">
                       <i class="fa fa-edit text-primary"></i> Edit
                    </a>

                    
                </div>
            </div>';

            $data[] = [
                0,
                $photo1,
                $photo2,
                $row['exp_year'],
                $row['title'],
                $row['subtitle'],
                $row['description'],
                $row['life_members_exp'],
                $row['annual_members_exp'],
                $action
            ];
        }

        echo json_encode(['data' => $data]);
    }

    /* ===============================
       ADD ABOUT US (POPUP)
    =============================== */
    public function form()
    {
        $this->load->view('admin/about_jnu/add_about_us');
    }

    public function add()
    {
        if ($this->input->post()) {

            $data = [
                'photo'                  => $this->upload_photo('photo'),
                'photo1'                 => $this->upload_photo('photo1'),
                'exp_year'               => $this->input->post('exp_year'),
                'title'                  => $this->input->post('title'),
                'subtitle'               => $this->input->post('subtitle'),
                'description'            => $this->input->post('description'),
                'life_members_exp'       => $this->input->post('life_members_exp'),
                'life_members_content'   => $this->input->post('life_members_content'),
                'annual_members_exp'     => $this->input->post('annual_members_exp'),
                'annual_members_content' => $this->input->post('annual_members_content'),
                'created_at'             => date('Y-m-d H:i:s')
            ];

            $this->db->insert('about_us', $data);
            $this->session->set_flashdata('success','About Us added successfully!');
            redirect('admin/about_jnu/about_us');
        }
    }

    /* ===============================
       EDIT ABOUT US (POPUP)
    =============================== */
    public function edit()
    {
        $id = $this->input->post('id');
        $data['about'] = $this->db->get_where('about_us', ['id' => $id])->row_array();
        $this->load->view('admin/about_jnu/edit_about_us', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'exp_year'               => $this->input->post('exp_year'),
            'title'                  => $this->input->post('title'),
            'subtitle'               => $this->input->post('subtitle'),
            'description'            => $this->input->post('description'),
            'life_members_exp'       => $this->input->post('life_members_exp'),
            'life_members_content'   => $this->input->post('life_members_content'),
            'annual_members_exp'     => $this->input->post('annual_members_exp'),
            'annual_members_content' => $this->input->post('annual_members_content'),
        ];

        if (!empty($_FILES['photo']['name'])) {
            $photo = $this->upload_photo('photo');
            if ($photo != '') $data['photo'] = $photo;
        }

        if (!empty($_FILES['photo1']['name'])) {
            $photo1 = $this->upload_photo('photo1');
            if ($photo1 != '') $data['photo1'] = $photo1;
        }

        $this->db->where('id', $id)->update('about_us', $data);
        $this->session->set_flashdata('success','About Us updated successfully!');
        redirect('admin/about_jnu/about_us');
    }

    /* ===============================
       DELETE ABOUT US
    =============================== */
    public function delete($id)
    {
        $this->db->delete('about_us', ['id' => $id]);
        $this->session->set_flashdata('success','About Us deleted successfully!');
        redirect('admin/about_jnu/about_us');
    }

    /* ===============================
       UPLOAD IMAGE
    =============================== */
    private function upload_photo($field_name)
    {
        if (!empty($_FILES[$field_name]['name'])) {

            $config['upload_path']   = FCPATH . 'uploads/images/about_us/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['encrypt_name']  = true;
            $config['max_size']      = 2048; // 2MB

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload($field_name)) {
                $file = $this->upload->data();
                return 'uploads/images/about_us/' . $file['file_name'];
            } else {
                log_message('error', $this->upload->display_errors());
            }
        }

        return '';
    }
    /* ===============================
   OBJECTIVE PAGE
================================ */
public function objective()
{
    $data['title'] = 'Objective';
    $data['objective'] = $this->db->get('objective')->row_array();

    $this->load->view('admin/includes/_header', $data);
    $this->load->view('admin/about_jnu/objective_list', $data);
    $this->load->view('admin/includes/_footer');
}
public function objective_datatable_json()
{
    $rows = $this->db->order_by('created_at','DESC')
                     ->get('objective')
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
                <a class="dropdown-item" href="javascript:void(0)"
                   onclick="edit_objective('.$row['id'].')">
                   <i class="fa fa-edit text-primary"></i> Edit
                </a>
            </div>
        </div>';

        $data[] = [
            0,
            $photo,
            $row['title'],
            $row['description'],
            $row['title1'],
            $row['title2'],
            $action
        ];
    }

    echo json_encode(['data'=>$data]);
}
public function objective_form()
{
    $this->load->view('admin/about_jnu/add_objective');
}
public function add_objective()
{
    if ($this->input->post()) {

        $data = [
            'photo'       => $this->upload_photo('photo'),
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),

            'title1'   => $this->input->post('title1'),
            'content'  => $this->input->post('content'),

            'title2'   => $this->input->post('title2'),
            'content2' => $this->input->post('content2'),

            'question'  => $this->input->post('question'),
            'answer'    => $this->input->post('answer'),

            'question2' => $this->input->post('question2'),
            'answer2'   => $this->input->post('answer2'),

            'question3' => $this->input->post('question3'),
            'answer3'   => $this->input->post('answer3'),

            'created_at'=> date('Y-m-d H:i:s')
        ];

        $this->db->insert('objective', $data);
        $this->session->set_flashdata('success','Objective added successfully!');
        redirect('admin/about_jnu/objective');
    }
}
public function edit_objective()
{
    $id = $this->input->post('id');
    $data['objective'] = $this->db
        ->get_where('objective',['id'=>$id])
        ->row_array();

    $this->load->view('admin/about_jnu/edit_objective', $data);
}
public function update_objective()
{
    $id = $this->input->post('id');

    $data = [
        'title'       => $this->input->post('title'),
        'description' => $this->input->post('description'),

        'title1'   => $this->input->post('title1'),
        'content'  => $this->input->post('content'),

        'title2'   => $this->input->post('title2'),
        'content2' => $this->input->post('content2'),

        'question'  => $this->input->post('question'),
        'answer'    => $this->input->post('answer'),

        'question2' => $this->input->post('question2'),
        'answer2'   => $this->input->post('answer2'),

        'question3' => $this->input->post('question3'),
        'answer3'   => $this->input->post('answer3'),
    ];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $this->upload_photo('photo');
        if ($photo) $data['photo'] = $photo;
    }

    $this->db->where('id',$id)->update('objective',$data);
    $this->session->set_flashdata('success','Objective updated successfully!');
    redirect('admin/about_jnu/objective');
}
public function delete_objective($id)
{
    $this->db->delete('objective',['id'=>$id]);
    $this->session->set_flashdata('success','Objective deleted successfully!');
    redirect('admin/about_jnu/objective');
}
/* =========================================================
   ACHIEVEMENT PAGE
========================================================= */
public function achievement()
{
    $data['title'] = 'Achievement';

    $this->load->view('admin/includes/_header', $data);
    $this->load->view('admin/about_jnu/achievement_list', $data);
    $this->load->view('admin/includes/_footer');
}

public function achievement_datatable_json()
{
    $rows = $this->db->order_by('created_at','DESC')
                     ->get('achievement')
                     ->result_array();

    $data = [];

    foreach ($rows as $row) {

        $photo = $row['photo']
            ? '<img src="'.base_url($row['photo']).'" width="60">'
            : '';

        $action = '
        <div class="dropdown">
            <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                <i class="fa fa-ellipsis-h"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="javascript:void(0)"
                   onclick="edit_achievement('.$row['id'].')">
                   <i class="fa fa-edit text-primary"></i> Edit
                </a>
                <a class="dropdown-item" 
                   href="'.base_url('admin/about_jnu/delete_achievement/'.$row['id']).'"
                   onclick="return confirm(\'Are you sure?\')">
                   <i class="fa fa-trash text-danger"></i> Delete
                </a>
            </div>
        </div>';

        $data[] = [
            0,
            $photo,
            $row['title'],
            $row['description'],
            $action
        ];
    }

    echo json_encode(['data'=>$data]);
}

public function achievement_form()
{
    $this->load->view('admin/about_jnu/add_achievement');
}

public function add_achievement()
{
    if ($this->input->post()) {

        $photo_path = '';
        if (!empty($_FILES['photo']['name'])) {
            $photo_path = $this->upload_photo('photo'); // your existing upload function
        }

        $data = [
            'photo'       => $photo_path,
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $this->db->insert('achievement', $data);
        $this->session->set_flashdata('success','Achievement added successfully!');
        redirect('admin/about_jnu/achievement');
    }
}

public function edit_achievement()
{
    $id = $this->input->post('id');

    $data['achievement'] = $this->db
        ->get_where('achievement',['id'=>$id])
        ->row_array();

    $this->load->view('admin/about_jnu/edit_achievement', $data);
}

public function update_achievement()
{
    $id = $this->input->post('id');

    $data = [
        'title'       => $this->input->post('title'),
        'description' => $this->input->post('description'),
    ];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $this->upload_photo('photo');
        if ($photo) {
            $data['photo'] = $photo;
        }
    }

    $this->db->where('id',$id)->update('achievement',$data);
    $this->session->set_flashdata('success','Achievement updated successfully!');
    redirect('admin/about_jnu/achievement');
}

public function delete_achievement($id)
{
    $this->db->delete('achievement',['id'=>$id]);
    $this->session->set_flashdata('success','Achievement deleted successfully!');
    redirect('admin/about_jnu/achievement');
}


}
