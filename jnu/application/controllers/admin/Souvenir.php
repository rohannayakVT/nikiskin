<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Souvenir extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth_check();
        $this->rbac->check_module_access();
        $this->load->database();
    }

    // =========================
    // LIST PAGE
    // =========================
    public function index()
    {
        $data['title'] = 'All Souvenirs';
        $this->load->view('admin/includes/_header');
        $this->load->view('admin/souvenir/souvenir_list', $data);
        $this->load->view('admin/includes/_footer');
    }

    // =========================
    // DATATABLE JSON
    // =========================
    public function datatable_json_souvenir()
    {
        $list = $this->db->order_by('created_at','DESC')
                         ->get('souvenir')
                         ->result_array();

        $data = [];
        $i = 0;

        foreach ($list as $row)
        {
            $action = '
            <div class="dropdown">
                <button class="btn btn-secondary btn-sm dropdown-toggle"
                        type="button" data-toggle="dropdown">
                    <i class="fa fa-ellipsis-h"></i>
                </button>

                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="javascript:void(0)"
                      onclick="open_souvenir_popup('.$row['id'].')"
>
                        <i class="fa fa-pencil text-warning"></i> Edit
                    </a>

                    <a class="dropdown-item text-danger"
                       href="'.base_url('admin/souvenir/delete_souvenir/'.$row['id']).'"
                       onclick="return confirm(\'Delete this souvenir?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </div>
            </div>';

            $data[] = [
                ++$i,
                date('d-m-Y', strtotime($row['created_at'])),
                $row['title'],
                $row['category'],
                $row['pdf']
                    ? '<a target="_blank" href="'.base_url('uploads/pdf/souvenir/'.$row['pdf']).'">
                        <i class="fa fa-file-pdf-o text-danger"></i>
                      </a>'
                    : '',
                $action
            ];
        }

        echo json_encode(['data' => $data]);
    }

    // =========================
    // ADD / EDIT
    // =========================
    public function add_edit_souvenir()
    {
        // SAVE FORM
        if ($this->input->post('title'))
        {
            $id = $this->input->post('id');

            $data = [
                'title'    => $this->input->post('title', true),
                'category' => $this->input->post('category', true),
            ];

            // PDF Upload
            if (!empty($_FILES['pdf']['name']))
            {
                if (!is_dir('./uploads/pdf/souvenir/')) {
                    mkdir('./uploads/pdf/souvenir/', 0777, true);
                }

                $config['upload_path']   = './uploads/pdf/souvenir/';
                $config['allowed_types'] = 'pdf';
                $config['max_size']      = 5120;

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('pdf')) {
                    echo $this->upload->display_errors();
                    exit;
                }

                $upload = $this->upload->data();
                $data['pdf'] = $upload['file_name'];
            }

            if ($id) {
                $this->db->where('id', $id)->update('souvenir', $data);
            } else {
                $this->db->insert('souvenir', $data);
            }

            redirect('admin/souvenir');
        }

        // LOAD FORM (AJAX)
        $id = $this->input->post('id');
        $data['row'] = $id
            ? $this->db->get_where('souvenir', ['id'=>$id])->row_array()
            : [];

        $this->load->view('admin/souvenir/souvenir_add_edit', $data);
    }

    // =========================
    // DELETE
    // =========================
    public function delete_souvenir($id)
    {
        $this->db->delete('souvenir', ['id' => $id]);
        redirect('admin/souvenir');
    }
}
