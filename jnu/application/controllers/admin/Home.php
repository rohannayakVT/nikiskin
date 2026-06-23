    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Home extends MY_Controller {

        public function __construct() {
            parent::__construct();
            auth_check(); 
            $this->rbac->check_module_access();

            $this->load->model('admin/admin_model', 'admin');
            $this->load->model('admin/Activity_model', 'activity_model');
        }

        /* ===============================
        TESTIMONIAL LIST
        =============================== */
        public function testimonial()
        {
            $data['title'] = 'Testimonial';
            $this->load->view('admin/includes/_header');
            $this->load->view('admin/home/testimonial_list', $data);
            $this->load->view('admin/includes/_footer');
        }

        /* ===============================
        DATATABLE JSON
        =============================== */
        public function datatable_json_testimonial()
        {
            $rows = $this->db->order_by('created_at', 'DESC')->get('testimonial')->result_array();
            $data = [];

        foreach($rows as $row)
    {
        $photo = $row['photo'] ? '<img src="'.base_url($row['photo']).'" width="50">' : '';

        $status = ($row['status']==1)
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Inactive</span>';

        $action = '
        <div class="dropdown">
        <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
            <i class="fa fa-ellipsis-h"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right">

            <a class="dropdown-item" href="javascript:void(0)" 
            onclick="edit_testimonial('.$row['id'].')">
            <i class="fa fa-edit text-primary"></i> Edit
            </a>

            <a class="dropdown-item text-danger"
            href="'.base_url("admin/home/delete_testimonial/".$row['id']).'"
            onclick="return confirm(\'Do you want to delete?\')">
            <i class="fa fa-trash"></i> Delete
            </a>

        </div>
        </div>';

        // ✅ Generate stars **before** adding to the array
        $rating_stars = str_repeat('<i class="fa fa-star text-warning"></i>', $row['rating']);
        $rating_stars .= str_repeat('<i class="fa fa-star-o text-warning"></i>', 5 - $row['rating']);

        $data[] = [
            0, // SL No will be auto-numbered in JS
            $photo,
            $row['name'],
            $row['designation'],
            $rating_stars, // use the variable here
            $row['description'],
            $status,
            $row['created_at'],
            $action
        ];
    }


            echo json_encode(['data' => $data]);
        }

        /* ===============================
        ADD TESTIMONIAL (POPUP)
        =============================== */
        public function testimonial_form()
        {
            $this->load->view('admin/home/add_testimonial');
        }

        public function add_testimonial()
        {
            if ($this->input->post()) {
                $data = [
                    'name'        => $this->input->post('name'),
                    'designation' => $this->input->post('designation'),
                    'description' => $this->input->post('description'),
                    'rating'      => $this->input->post('rating'),
                    'status'      => $this->input->post('status'),
                    'photo'       => $this->upload_testimonial_photo(),
                    'created_at'  => date('Y-m-d H:i:s')
                ];

                $this->db->insert('testimonial', $data);
                $this->session->set_flashdata('success','Testimonial added successfully!');
                redirect('admin/home/testimonial');
            }
        }

        /* ===============================
        EDIT TESTIMONIAL (POPUP)
        =============================== */
        public function edit_testimonial()
        {
            $id = $this->input->post('id');
            $data['testimonial'] = $this->db->get_where('testimonial', ['id' => $id])->row_array();
            $this->load->view('admin/home/edit_testimonial', $data);
        }

        public function update_testimonial()
        {
            $id = $this->input->post('id');

            $data = [
                'name'        => $this->input->post('name'),
                'designation' => $this->input->post('designation'),
                'description' => $this->input->post('description'),
                'rating'      => $this->input->post('rating'),
                'status'      => $this->input->post('status')
            ];

            if (!empty($_FILES['photo']['name'])) {
                $photo = $this->upload_testimonial_photo();
                if ($photo != '') {
                    $data['photo'] = $photo;
                }
            }

            $this->db->where('id', $id)->update('testimonial', $data);
            $this->session->set_flashdata('success','Testimonial updated successfully!');
            redirect('admin/home/testimonial');
        }

        /* ===============================
        DELETE
        =============================== */
        public function delete_testimonial($id)
        {
            $this->db->delete('testimonial', ['id' => $id]);
            $this->session->set_flashdata('success','Testimonial deleted successfully!');
            redirect('admin/home/testimonial');
        }

        /* ===============================
        IMAGE UPLOAD
        =============================== */
        private function upload_testimonial_photo()
        {
            if (!empty($_FILES['photo']['name'])) {

                $config['upload_path']   = FCPATH . 'uploads/images/testimonial/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['encrypt_name'] = true;
                $config['max_size']     = 2048; // 2MB

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload('photo')) {
                    $file = $this->upload->data();
                    return 'uploads/images/testimonial/' . $file['file_name'];
                } else {
                    log_message('error', $this->upload->display_errors());
                }
            }

            return '';
        }



        /* ===============================
   TEAM LIST
================================ */
public function team()
{
    $data['title'] = 'Team';
    $this->load->view('admin/includes/_header');
    $this->load->view('admin/home/team_list', $data);
    $this->load->view('admin/includes/_footer');
}

/* ===============================
   TEAM DATATABLE JSON
================================ */
public function datatable_json_team()
{
    $rows = $this->db->order_by('created_at', 'DESC')->get('team')->result_array();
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
                   onclick="edit_team('.$row['id'].')">
                   <i class="fa fa-edit text-primary"></i> Edit
                </a>

                <a class="dropdown-item text-danger"
                   href="'.base_url("admin/home/delete_team/".$row['id']).'"
                   onclick="return confirm(\'Do you want to delete?\')">
                   <i class="fa fa-trash"></i> Delete
                </a>

            </div>
        </div>';

        $data[] = [
            0, // SL No (auto in JS)
            $photo,
            $row['name'],
            $row['designation'],
            $row['created_at'],
            $action
        ];
    }

    echo json_encode(['data' => $data]);
}
public function team_form()
{
    $this->load->view('admin/home/add_team');
}

public function add_team()
{
    if ($this->input->post()) {

        $data = [
            'name'        => $this->input->post('name'),
            'designation' => $this->input->post('designation'),
            'photo'       => $this->upload_team_photo(),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $this->db->insert('team', $data);
        $this->session->set_flashdata('success','Team member added successfully!');
        redirect('admin/home/team');
    }
}
public function edit_team()
{
    $id = $this->input->post('id');
    $data['team'] = $this->db->get_where('team', ['id' => $id])->row_array();
    $this->load->view('admin/home/edit_team', $data);
}

public function update_team()
{
    $id = $this->input->post('id');

    $data = [
        'name'        => $this->input->post('name'),
        'designation' => $this->input->post('designation'),
    ];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $this->upload_team_photo();
        if ($photo != '') {
            $data['photo'] = $photo;
        }
    }

    $this->db->where('id', $id)->update('team', $data);
    $this->session->set_flashdata('success','Team member updated successfully!');
    redirect('admin/home/team');
}
public function delete_team($id)
{
    $this->db->delete('team', ['id' => $id]);
    $this->session->set_flashdata('success','Team member deleted successfully!');
    redirect('admin/home/team');
}
private function upload_team_photo()
{
    if (!empty($_FILES['photo']['name'])) {

        $config['upload_path']   = FCPATH . 'uploads/images/team/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['encrypt_name']  = true;
        $config['max_size']      = 2048;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->load->library('upload');
        $this->upload->initialize($config);

        if ($this->upload->do_upload('photo')) {
            $file = $this->upload->data();
            return 'uploads/images/team/' . $file['file_name'];
        }
    }
    return '';
}


/* ===============================
   EVENTS LIST
================================ */
public function events()
{
    $data['title'] = 'Events';
    $this->load->view('admin/includes/_header');
    $this->load->view('admin/home/events_list', $data);
    $this->load->view('admin/includes/_footer');
}

/* ===============================
   EVENTS DATATABLE JSON
================================ */
public function datatable_json_events()
{
    $rows = $this->db->order_by('created_at', 'DESC')->get('events')->result_array();
    $data = [];

    foreach ($rows as $row) {

        $photo = $row['photo']
            ? '<img src="'.base_url($row['photo']).'" width="60">'
            : '';

        $status = ($row['status'] == 1)
            ? '<span class="badge badge-success">Active</span>'
            : '<span class="badge badge-danger">Inactive</span>';

        $action = '
        <div class="dropdown">
            <a href="#" data-toggle="dropdown" class="btn btn-sm btn-light">
                <i class="fa fa-ellipsis-h"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">

                <a class="dropdown-item" href="javascript:void(0)"
                   onclick="edit_event('.$row['id'].')">
                   <i class="fa fa-edit text-primary"></i> Edit
                </a>

                <a class="dropdown-item text-danger"
                   href="'.base_url("admin/home/delete_event/".$row['id']).'"
                   onclick="return confirm(\'Do you want to delete?\')">
                   <i class="fa fa-trash"></i> Delete
                </a>

            </div>
        </div>';

        $data[] = [
            0, // SL No (auto from DataTable)
            $photo,
            date('d-m-Y', strtotime($row['event_date'])),
            $row['title'],
            $row['subtitle'],
            $status,
            $row['created_at'],
            $action
        ];
    }

    echo json_encode(['data' => $data]);
}

/* ===============================
   ADD EVENT FORM
================================ */
public function event_form()
{
    $this->load->view('admin/home/add_event');
}

/* ===============================
   ADD EVENT
================================ */
public function add_event()
{
    if ($this->input->post()) {

        $data = [
            'event_date' => $this->input->post('event_date'),
            'title'      => $this->input->post('title'),
            'subtitle'   => $this->input->post('subtitle'),
            'status'     => $this->input->post('status'),
            'photo'      => $this->upload_event_photo(),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('events', $data);
        $this->session->set_flashdata('success', 'Event added successfully!');
        redirect('admin/home/events');
    }
}

/* ===============================
   EDIT EVENT (AJAX)
================================ */
public function edit_event()
{
    $id = $this->input->post('id');
    $data['event'] = $this->db->get_where('events', ['id' => $id])->row_array();
    $this->load->view('admin/home/edit_event', $data);
}

/* ===============================
   UPDATE EVENT
================================ */
public function update_event()
{
    $id = $this->input->post('id');

    $data = [
        'event_date' => $this->input->post('event_date'),
        'title'      => $this->input->post('title'),
        'subtitle'   => $this->input->post('subtitle'),
        'status'     => $this->input->post('status'),
    ];

    if (!empty($_FILES['photo']['name'])) {
        $photo = $this->upload_event_photo();
        if ($photo != '') {
            $data['photo'] = $photo;
        }
    }

    $this->db->where('id', $id)->update('events', $data);
    $this->session->set_flashdata('success', 'Event updated successfully!');
    redirect('admin/home/events');
}

/* ===============================
   DELETE EVENT
================================ */
public function delete_event($id)
{
    $this->db->delete('events', ['id' => $id]);
    $this->session->set_flashdata('success', 'Event deleted successfully!');
    redirect('admin/home/events');
}

/* ===============================
   UPLOAD EVENT PHOTO
================================ */
private function upload_event_photo()
{
    if (!empty($_FILES['photo']['name'])) {

        $config['upload_path']   = FCPATH . 'uploads/images/events/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['encrypt_name']  = true;
        $config['max_size']      = 2048;

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }

        $this->load->library('upload');
        $this->upload->initialize($config);

        if ($this->upload->do_upload('photo')) {
            $file = $this->upload->data();
            return 'uploads/images/events/' . $file['file_name'];
        }
    }
    return '';
}

    }
