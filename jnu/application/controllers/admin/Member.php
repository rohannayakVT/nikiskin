<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends MY_Controller {

    public function __construct() {
        parent::__construct();
        auth_check(); // check login auth
        $this->rbac->check_module_access();

        $this->load->database();
        $this->load->helper('url');
    }

    //-----------------------------------------------------
    // Non Members Page
    //-----------------------------------------------------
    public function nonmember() {
        $data['title'] = 'Non Members';
        $this->load->view('admin/includes/_header');
        $this->load->view('admin/member/nonmember', $data);
        $this->load->view('admin/includes/_footer');
    }

    //-----------------------------------------------------
    // All Members Page
    //-----------------------------------------------------
    public function allmember() {
        $data['title'] = 'All Members';
        $this->load->view('admin/includes/_header');
        $this->load->view('admin/member/allmember', $data);
        $this->load->view('admin/includes/_footer');
    }

    //-----------------------------------------------------
    // Datatable JSON for Non Members (is_allowed = 0)
    //-----------------------------------------------------
    public function datatable_json_non() {
        $rows = $this->db->where('is_allowed', 0)
                         ->order_by('created_at', 'DESC')
                         ->get('registrations')
                         ->result_array();

        $data = [];
foreach ($rows as $index => $row) {

    $viewUrl   = base_url('admin/member/nonmemberview/' . $row['id']);
    $editUrl   = base_url('admin/member/nonmemberedit/' . $row['id']);
    $deleteUrl = base_url('admin/member/delete/' . $row['id']);

     // Profile Photo HTML
        $profile_photo = $row['profile_photo'] 
            ? '<img src="'.base_url('uploads/images/profile_photo/'.$row['profile_photo']).'" 
                    alt="Profile" 
                    style="width:50px;height:50px;border-radius:50%;">' 
            : '<img src="'.base_url('assets/images/default.png').'" 
                    alt="No Photo" 
                    style="width:50px;height:50px;border-radius:50%;">';

    $action = '
    <div class="d-flex align-items-center">

        <!-- Allow Permission Button -->
        <button class="btn btn-sm btn-success mr-2"
                onclick="allowPermission('.$row['id'].')">
            <i class="fa fa-check"></i> Allow
        </button>

        <!-- Three Dot Menu -->
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle"
                    type="button"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false">
                <i class="fa fa-ellipsis-h"></i>
            </button>

            <div class="dropdown-menu dropdown-menu-right">

                <a class="dropdown-item" href="'.$viewUrl.'">
                    <i class="fa fa-eye text-info"></i> View
                </a>

                <a class="dropdown-item" href="'.$editUrl.'">
                    <i class="fa fa-edit text-primary"></i> Edit
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item text-danger"
                   href="'.$deleteUrl.'"
                   onclick="return confirm(\'Do you want to delete?\')">
                    <i class="fa fa-trash"></i> Delete
                </a>

            </div>
        </div>
    </div>';
            $data[] = [
                $index + 1,
                 $profile_photo,  
                $row['full_name'],
                $row['contact_number'],
                $row['email'],
                $row['school'] ?: '-',
                $row['centre'] ?: '-',
                $row['year_of_passing'] ?: '-',
                $row['degree'] ?: '-',
                // $row['username'],
                // $row['current_location'] ?: '-',
                $row['type'],
                $action
            ];
        }

        $this->output->set_content_type('application/json')
                     ->set_output(json_encode(['data' => $data]));
    }
public function nonmemberedit($id)
{
    // Fetch member data
    $member = $this->db->get_where('registrations', ['id' => $id])->row_array();

    if (!$member) {
        show_404();
    }

    // If form submitted
    if ($this->input->post()) {

        $updateData = [
            'full_name'                    => $this->input->post('full_name'),
            'contact_number'               => $this->input->post('contact_number'),
            'email'                        => $this->input->post('email'),
            'type'                         => $this->input->post('type'),
            'year_of_joining'              => $this->input->post('year_of_joining'),
            'school'                       => $this->input->post('school'),
            'centre'                       => $this->input->post('centre'),
            'year_of_passing'              => $this->input->post('year_of_passing'),
            'degree'                       => $this->input->post('degree'),
            'deregistered_details'         => $this->input->post('deregistered_details'),
            'guide_supervisor_engagement'  => $this->input->post('guide_supervisor_engagement'),
            'current_location'             => $this->input->post('current_location'),
            'password'                     => $this->input->post('password'),
            'is_allowed'                   => $this->input->post('is_allowed')
        ];
          // ==============================
        if (!empty($_FILES['profile_photo']['name'])) {

            $config['upload_path']   = './uploads/images/profile_photo/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 2048;
            $config['file_name']     = time().'_'.$_FILES['profile_photo']['name'];

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('profile_photo')) {
                $uploadData = $this->upload->data();
                $updateData['profile_photo'] = $uploadData['file_name'];

                // Optional: delete old photo
                if(!empty($member['profile_photo']) && file_exists('./uploads/images/profile_photo/'.$member['profile_photo'])) {
                    unlink('./uploads/images/profile_photo/'.$member['profile_photo']);
                }

            } else {
                // Display upload error
                echo $this->upload->display_errors();
                exit;
            }
        }

        $this->db->where('id', $id)->update('registrations', $updateData);

        redirect('admin/member/nonmember');
    }

    $data['title']  = 'Edit Non Member';
    $data['member'] = $member;

    $this->load->view('admin/includes/_header');
    $this->load->view('admin/member/nonmemberedit', $data);
    $this->load->view('admin/includes/_footer');
}
 public function nonmemberview($id = null) {
        if(!$id) show_404();

        $member = $this->db->get_where('registrations', ['id' => $id])->row_array();

        if(!$member) show_404();

        $data['member'] = $member;
        $data['title']  = 'View Member';

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/member/nonmemberview', $data);
        $this->load->view('admin/includes/_footer');
    }
    
    //-----------------------------------------------------
    // Datatable JSON for All Members (is_allowed = 1)
    //-----------------------------------------------------
public function datatable_json_all()
{
    $rows = $this->db
        ->where('is_allowed', 1)
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();

    $data = [];

    foreach ($rows as $index => $row) {

        // Profile photo or default
        $photo = '<img src="' . 
                 base_url('uploads/images/profile_photo/' . ($row['profile_photo'] ?: 'default.png')) . 
                 '" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">';

        // Actions dropdown
        $action = '
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle"
                type="button"
                id="actionMenu'.$row['id'].'"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="fa fa-ellipsis-h"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="actionMenu'.$row['id'].'">
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/view/'.$row['id']).'">
                        <i class="fa fa-eye"></i> View
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/edit/'.$row['id']).'">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-danger"
                       href="'.base_url('admin/member/delete/'.$row['id']).'"
                       onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </li>
            </ul>
        </div>';

        $data[] = [
            $index + 1,    // SL No
            $photo,        // Profile photo
            $row['full_name'],
            $row['contact_number'],
            $row['email'],
            $row['school'] ?: '-',
            $row['centre'] ?: '-',
            $row['year_of_passing'] ?: '-',
            $row['degree'] ?: '-',
            ucfirst($row['type']),
            $action
        ];
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['data' => $data]));
}




    //-----------------------------------------------------
    // Allow Permission
    //-----------------------------------------------------
    // public function allow_permission($id) {
    //     $this->db->where('id', $id)
    //              ->update('registrations', ['is_allowed' => 1]);
    //     echo json_encode(['status' => 'success']);
    // }
public function allow_permission($id) {
    // 1️⃣ Get the user first
    $user = $this->db->get_where('registrations', ['id' => $id])->row();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
        return;
    }

    // 2️⃣ Update is_allowed
    $this->db->where('id', $id)->update('registrations', ['is_allowed' => 1]);

    // if ($this->db->affected_rows() > 0) {

    //     $subject = "Your JNU Odisha Account is Approved!";
    //     $loginUrl = "base_url('member-login')";

    //     $message = "
    //     <div style='font-family: Arial, sans-serif; line-height:1.6; color:#333;'>
    //         <h2 style='color:#004aad;'>Welcome to JNU Odisha!</h2>
    //         <p>Dear <strong>{$user->full_name}</strong>,</p>
    //         <p>Your registration with <b>JNU Odisha</b> has been approved by our admin. You can now login using the credentials below:</p>
    //         <p>
    //             <strong>Username:</strong> {$user->username}<br>
    //             <strong>Password:</strong> {$user->password}
    //         </p>
    //         <p>
    //             <a href='{$loginUrl}' 
    //               style='display:inline-block; padding:10px 20px; background-color:#004aad; color:#fff; text-decoration:none; border-radius:5px;'>
    //               Login to your account
    //             </a>
    //         </p>
    //         <p>Thank you,<br>JNU Odisha Team</p>
    //     </div>";

    //     $headers  = "MIME-Version: 1.0\r\n";
    //     $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    //     $headers .= "From: JNU Odisha <no-reply@jnu.com>\r\n";
    //     $headers .= "Return-Path: no-reply@jnu.com\r\n";

    //     // 4️⃣ Send email using mail()
    //     if(mail($user->email, $subject, $message, $headers)) {
    //         echo json_encode(['status' => 'success', 'message' => 'User allowed and email sent successfully!']);
    //     } else {
    //         echo json_encode(['status' => 'error', 'message' => 'User allowed but email failed to send.']);
    //     }

    // } else {
    //     echo json_encode(['status' => 'error', 'message' => 'No changes made.']);
    // }
if ($this->db->affected_rows() > 0) {

    $subject  = "Your JNU Odisha Account is Approved!";
    $loginUrl = base_url('member-login');   // FIXED

    $message = "
<div style='font-family:Arial,sans-serif;background:#f4f6fb;padding:30px 0;'>
  <table width='100%' cellpadding='0' cellspacing='0'>
    <tr>
      <td align='center'>
        <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:10px;overflow:hidden;'>

          <tr>
            <td style='background:#ef0548;padding:20px;text-align:center;color:#ffffff;'>
              <h2 style='margin:0;'>JNU Odisha</h2>
              <p style='margin:5px 0 0;'>Account Approved</p>
            </td>
          </tr>

          <tr>
            <td style='padding:30px;color:#333;font-size:15px;line-height:1.6;'>
              <p>Dear <strong>{$user->full_name}</strong>,</p>

              <p>
                Your registration with <strong>JNU Odisha</strong> has been 
                <span style='color:#ef0548;font-weight:bold;'>approved</span> by our admin.
              </p>

              <p><strong>Your Login Credentials:</strong></p>

              <div style='background:#f9fafc;border:1px solid #e1e5ee;padding:15px;border-radius:6px;'>
                Username: <strong>{$user->username}</strong><br>
                Password: <strong>{$user->password}</strong>
              </div>

              <p style='margin-top:20px;'>
                You can now login to your account using the button below.
              </p>

              <p style='text-align:center;margin:30px 0;'>
                <a href='{$loginUrl}' 
                   style='background:#ef0548;color:#ffffff;padding:12px 25px;
                          text-decoration:none;border-radius:6px;font-weight:bold;display:inline-block;'>
                  Login to Your Account
                </a>
              </p>

              <p>Regards,<br><strong>JNU Odisha Team</strong></p>
            </td>
          </tr>

          <tr>
            <td style='background:#f1f1f1;padding:15px;text-align:center;font-size:12px;color:#777;'>
              © " . date('Y') . " JNU Odisha. All rights reserved.
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</div>";

    // HEADERS (UNCOMMENTED)
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: JNU Odisha <no-reply@jnu.com>\r\n";
    $headers .= "Return-Path: no-reply@jnu.com\r\n";

    if (mail($user->email, $subject, $message, $headers)) {
        echo json_encode(['status' => 'success', 'message' => 'User allowed and email sent successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User allowed but email failed to send.']);
    }

}
else {
    echo json_encode(['status' => 'error', 'message' => 'No changes made.']);
}

}



    //-----------------------------------------------------
    // Delete Member
    //-----------------------------------------------------
    public function delete($id) {
        $this->db->delete('registrations', ['id' => $id]);
        $this->session->set_flashdata('success', 'Member deleted successfully!');
        // Go back to the page where delete was clicked
        redirect($_SERVER['HTTP_REFERER']);
    }

    //-----------------------------------------------------
// View Member
//-----------------------------------------------------
public function view($id) {
    $data['member'] = $this->db->get_where('registrations', ['id' => $id])->row_array();
    if (!$data['member']) {
        $this->session->set_flashdata('error', 'Member not found!');
        redirect('admin/member/allmember');
    }
    $data['title'] = 'View Member';
    $this->load->view('admin/includes/_header', $data);
    $this->load->view('admin/member/view', $data);
    $this->load->view('admin/includes/_footer');
}

//-----------------------------------------------------
// Edit Member
//-----------------------------------------------------
public function edit($id) {
    $data['member'] = $this->db->get_where('registrations', ['id' => $id])->row_array();
    if (!$data['member']) {
        $this->session->set_flashdata('error', 'Member not found!');
        redirect('admin/member/allmember');
    }

    $data['title'] = 'Edit Member';

    // Handle form submission
    if ($this->input->post()) {
        $update = [
            'full_name' => $this->input->post('full_name'),
            'contact_number' => $this->input->post('contact_number'),
            'email' => $this->input->post('email'),
            'school' => $this->input->post('school'),
            'centre' => $this->input->post('centre'),
            'year_of_passing' => $this->input->post('year_of_passing'),
            'degree' => $this->input->post('degree'),
            'current_location' => $this->input->post('current_location'),
        ];
        if (!empty($_FILES['profile_photo']['name'])) {
        $config['upload_path'] = './uploads/images/profile_photo/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['file_name'] = time() . '_' . $_FILES['profile_photo']['name'];
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('profile_photo')) {
            $uploadData = $this->upload->data();
            $update['profile_photo'] = $uploadData['file_name'];

            // Optional: Delete old photo if exists
            if (!empty($member['profile_photo']) && file_exists('./uploads/images/profile_photo/'.$member['profile_photo'])) {
                unlink('./uploads/images/profile_photo/'.$member['profile_photo']);
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('admin/member/edit/'.$id);
        }
    }
        $this->db->where('id', $id)->update('registrations', $update);
        $this->session->set_flashdata('success', 'Member updated successfully!');
        redirect('admin/member/allmember');
    }

    $this->load->view('admin/includes/_header', $data);
    $this->load->view('admin/member/edit', $data);
    $this->load->view('admin/includes/_footer');
}
//-----------------------------------------------------
// Life Members Page
//-----------------------------------------------------
public function lifemember() {
    $data['title'] = 'Life Members';
    $this->load->view('admin/includes/_header');
    $this->load->view('admin/member/lifemember', $data);
    $this->load->view('admin/includes/_footer');
}
//-----------------------------------------------------
// Datatable JSON for Life Members
//-----------------------------------------------------
public function datatable_json_life()
{
    $rows = $this->db
        ->where('type', 'life')
        ->where('is_allowed', 1)
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();

    $data = [];
    foreach ($rows as $index => $row) {
         // ✅ Profile Photo
        $profile_photo = '<img src="' . 
            base_url('uploads/images/profile_photo/' . ($row['profile_photo'] ?: 'noimg.jpg')) . 
            '" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">';


        // ✅ DROPDOWN ACTION BUTTON
        $action = '
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionMenu'.$row['id'].'" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-ellipsis-h"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="actionMenu'.$row['id'].'">
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/view/'.$row['id']).'">
                        <i class="fa fa-eye"></i> View
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/edit/'.$row['id']).'">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-danger" href="'.base_url('admin/member/delete/'.$row['id']).'" onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </li>
            </ul>
        </div>';

        $data[] = [
            $index + 1,
            $profile_photo, 
            $row['full_name'],
            $row['contact_number'],
            $row['email'],
            $row['school'] ?: '-',
            $row['centre'] ?: '-',
            $row['year_of_passing'] ?: '-',
            $row['degree'] ?: '-',
            $row['type'],
            $action // last column for action dropdown
        ];
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['data' => $data]));
}


//-----------------------------------------------------
// Annual Members Page (Approved)
//-----------------------------------------------------
public function annualmember() {
    $data['title'] = 'Approved Annual Members';
    $this->load->view('admin/includes/_header');
    $this->load->view('admin/member/annualmember', $data);
    $this->load->view('admin/includes/_footer');
}

//-----------------------------------------------------
// Datatable JSON for Annual Members (is_allowed = 1)
//-----------------------------------------------------
public function datatable_json_annual() {
    $rows = $this->db
        ->where('type', 'annual')
        ->where('is_allowed', 1)
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();

    $data = [];
    foreach ($rows as $index => $row) {
         $profile_photo = '<img src="' . 
            base_url('uploads/images/profile_photo/' . ($row['profile_photo'] ?: 'noimg.jpg')) . 
            '" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">';
        $action = '
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionMenu'.$row['id'].'" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-ellipsis-h"></i>
            </button>
            <ul class="dropdown-menu" aria-labelledby="actionMenu'.$row['id'].'">
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/view/'.$row['id']).'">
                        <i class="fa fa-eye"></i> View
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="'.base_url('admin/member/edit/'.$row['id']).'">
                        <i class="fa fa-edit"></i> Edit
                    </a>
                </li>
                <li>
                    <a class="dropdown-item text-danger" href="'.base_url('admin/member/delete/'.$row['id']).'" onclick="return confirm(\'Do you want to delete?\')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </li>
            </ul>
        </div>';

        $data[] = [
            $index + 1,
             $profile_photo, 
            $row['full_name'],
            $row['contact_number'],
            $row['email'],
             $row['password'],
            $row['school'] ?: '-',
            $row['centre'] ?: '-',
            $row['year_of_passing'] ?: '-',
            $row['degree'] ?: '-',
            $row['type'],
           
            $action
        ];
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['data' => $data]));
}
// export
// Export all Life Members to CSV
public function export_life_members() {
    $this->load->dbutil();
    $this->load->helper('download');

    // Get all Life Members who are allowed
    $query = $this->db
        ->select('full_name, contact_number, email, type, year_of_joining, school, centre, year_of_passing, degree, deregistered_details, guide_supervisor_engagement, current_location, username, password') // Exclude id, created_at, is_allowed
        ->from('registrations')
        ->where('type', 'life')
        ->where('is_allowed', 1)
        ->get()
        ->result_array();

    // Add SL No column
    $data_with_sl = [];
    foreach ($query as $index => $row) {
        $row_with_sl = ['SL No' => $index + 1] + $row; // SL No as first column
        $data_with_sl[] = $row_with_sl;
    }

    // Convert array to CSV
    $delimiter = ",";
    $newline = "\r\n";
    $enclosure = '"';
    $csv_data = '';

    if (!empty($data_with_sl)) {
        // Column headers
        $csv_data .= implode($delimiter, array_keys($data_with_sl[0])) . $newline;

        // Data rows
        foreach ($data_with_sl as $row) {
            $csv_data .= implode($delimiter, array_map(function($field) use ($enclosure) {
                return $enclosure . str_replace($enclosure, $enclosure.$enclosure, $field) . $enclosure;
            }, $row)) . $newline;
        }
    }

    // Force download
    force_download('life_members.csv', $csv_data);
}


// Export all Annual Members to CSV
// -----------------------------------------------------
// Export all Annual Members (NO id, created_at, is_allowed)
// -----------------------------------------------------
public function export_annual_members()
{
    $this->load->helper('download');

    $rows = $this->db
               ->select('full_name, contact_number, email, type, year_of_joining, school, centre, year_of_passing, degree, deregistered_details, guide_supervisor_engagement, current_location, username, password') // Exclude id, created_at, is_allowed

        ->where('type', 'annual')
        ->where('is_allowed', 1)
        ->get('registrations')
        ->result_array();

    $data = [];
    foreach ($rows as $i => $row) {
        $data[] = array_merge(['SL No' => $i + 1], $row);
    }

    $csv = '';
    if (!empty($data)) {
        $csv .= implode(',', array_keys($data[0])) . "\n";
        foreach ($data as $row) {
            $csv .= '"' . implode('","', $row) . '"' . "\n";
        }
    }

    force_download('annual_members_with_password.csv', $csv);
}


public function export_all_members()
{
    $this->load->helper('download');

    $rows = $this->db
                      ->select('full_name, contact_number, email, type, year_of_joining, school, centre, year_of_passing, degree, deregistered_details, guide_supervisor_engagement, current_location, username, password') // Exclude id, created_at, is_allowed

        ->where('is_allowed', 1)
        ->get('registrations')
        ->result_array();

    $csv = '';
    if (!empty($rows)) {
        // Header
$csv .= "SL No,Full Name,Contact,Email,Membership Type,Year of Joining,School,Centre,Year of Passing,Degree,Deregistered Details,Guide/Supervisor Engagement,Current Location,Username,Password\n";

        foreach ($rows as $i => $row) {
            $csv .= ($i + 1).',"'
                 . implode('","', $row)
                 . "\"\n";
        }
    }

    force_download('all_members.csv', $csv);
}


}
