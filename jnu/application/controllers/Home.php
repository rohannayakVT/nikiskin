
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session'); // ✅ MUST HAVE
$this->load->library('email');

        // Load database and helpers
        $this->load->database();
        $this->load->helper('url');

        // Load language
        $language = $this->session->userdata('language') ? $this->session->userdata('language') : 'english';
        $this->lang->load("site", $language);
    }

    public function index() {
        $data = [];
          $this->load->database();

        // fetch testimonials directly
        $data['testimonials'] = $this->db
            ->where('status', 1)
            ->order_by('id', 'DESC')
            ->get('testimonial')
            ->result();

             // Team members
    $data['teams'] = $this->db
        ->order_by('id', 'DESC')
        ->get('team')
        ->result();
  // 🔥 EVENTS (frontend)
    $data['events'] = $this->db
        ->where('status', 1)
        ->order_by('event_date', 'DESC')
        ->limit(3) // show only 3 on home page
        ->get('events')
        ->result();
        
          $data['about'] = $this->db
        ->order_by('id', 'DESC')
        ->limit(1)
        ->get('about_us')
        ->row_array();

        $this->load->view('common/header');
        $this->load->view('index', $data);
        $this->load->view('common/footer');
    }

    

    public function about() {
        $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='about'")->row_array();
         $data['about'] = $this->db
        ->order_by('id', 'DESC')
        ->limit(1)
        ->get('about_us')
        ->row_array();
        $this->load->view('common/header');
        $this->load->view('about', $data);
        $this->load->view('common/footer');
    }

    public function Aims() {
        $data = [];
        // get latest objective (or first row)
    $data['objective'] = $this->db
        ->order_by('created_at', 'DESC')
        ->get('objective')
        ->row_array();
        $this->load->view('common/header');
        $this->load->view('Aims', $data);
        $this->load->view('common/footer');
    }

    public function Achievement() {
        $data = [];
         $data['achievements'] = $this->db
        ->order_by('created_at','DESC')
        ->get('achievement')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('Achievement', $data);
        $this->load->view('common/footer');
    }

   public function Presidents()
    {
        // fetch data directly from DB
        $data['presidents'] = $this->db
            ->order_by('created_at', 'DESC')
            ->get('president')   // table name
            ->result_array();

        $this->load->view('common/header');
        $this->load->view('Presidents', $data);
        $this->load->view('common/footer');
    }

    public function Secretaries() {
        $data = [];
         $this->load->database();

    $data['secretaries'] = $this->db
        ->where('status', 1)              // only active (optional)
        ->order_by('created_at', 'DESC')
        ->get('secretaries')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('Secretaries', $data);
        $this->load->view('common/footer');
    }

    public function Committee() {
        $data = [];
          $this->load->database();

    $data['committee'] = $this->db
        ->order_by('created_at', 'DESC')
        ->get('committee')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('Committee', $data);
        $this->load->view('common/footer');
    }

    public function BAMember() {
        $data = [];
        $this->load->view('common/header');
        $this->load->view('BAMember', $data);
        $this->load->view('common/footer');
    }

    // Form submission
public function register()
{
    if (!$this->input->post()) {
        redirect('home/BAMember');
        return;
    }

    $username = $this->input->post('username', true);
    $email = $this->input->post('email', true);
    $password_plain = $this->input->post('password', true);

    // Check username exists
    $this->db->where('username', $username);
    if ($this->db->get('registrations')->row()) {
        echo "<script>alert('Username already exists! Please choose another username.'); window.history.back();</script>";
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email address!'); window.history.back();</script>";
        exit;
    }

    // Profile photo upload
    $profile_photo = null;
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload_path = './uploads/images/profile_photo/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 2048,
            'file_name'     => time().'_'.$_FILES['profile_photo']['name']
        ];

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('profile_photo')) {
            $uploadData = $this->upload->data();
            $profile_photo = $uploadData['file_name'];
        } else {
            echo $this->upload->display_errors();
            exit;
        }
    }

    // Insert data
    $data = [
        'full_name' => $this->input->post('full_name', true),
        'contact_number' => $this->input->post('contact_number', true),
        'email' => $email,
        'type' => $this->input->post('type'),
        'year_of_joining' => (int)$this->input->post('year_of_joining'),
        'school' => $this->input->post('school', true),
        'centre' => $this->input->post('centre', true),
        'year_of_passing' => $this->input->post('year_of_passing', true),
        'degree' => $this->input->post('degree', true),
        'deregistered_details' => $this->input->post('deregistered_details', true),
        'guide_supervisor_engagement' => $this->input->post('guide_supervisor_engagement', true),
        'current_location' => $this->input->post('current_location', true),
        'username' => $username,
        'password' => $password_plain, // store plain password
        'profile_photo' => $profile_photo
    ];

    $this->db->insert('registrations', $data);

//     if ($this->db->affected_rows() > 0) {
//         $subject = "Thank you for joining JNU Odisha";
//         $message = "
//  <p>Welcome to JNU Odisha</p>
//             <p>Dear ".$this->input->post('full_name', true).",</p>
//             <p>Thank you for joining JNU Odisha.</p>
//             <p>Your application has been submitted successfully.</p>
//             <p>Your login credentials:</p>
//             <p>Username: <b>{$username}</b><br>Password: <b>{$password_plain}</b></p>
//             <p>You May login in once your membership is approved:</p>
//             <p><a href='".base_url('member-login')."'>Login to your account</a></p>
//             <p>Regards,<br>JNU Odisha Team</p>
        
//         ";

//         $headers  = "MIME-Version: 1.0\r\n";
//         $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
//         $headers .= "From: JNU Odisha <no-reply@jnu.com>\r\n";
//         $headers .= "Return-Path: no-reply@jnu.com\r\n";

//         mail($email, $subject, $message, $headers);

//         $this->session->set_flashdata('username', $username);
//         $this->session->set_flashdata('password', $password_plain);
//         redirect('home/thankyou');
//     }
if ($this->db->affected_rows() > 0) {

    $full_name = $this->input->post('full_name', true);
    $login_url = base_url('member-login');

    $subject = "Thank you for joining JNU Odisha";

    $message = "
    <div style='font-family:Arial,sans-serif;background:#f4f6fb;padding:30px 0;'>
      <table width='100%' cellpadding='0' cellspacing='0'>
        <tr>
          <td align='center'>
            <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:10px;overflow:hidden;'>

              <tr>
                <td style='background:#ef0548;padding:20px;text-align:center;color:#ffffff;'>
                  <h2 style='margin:0;'>JNU Odisha</h2>
                  <p style='margin:5px 0 0;'>Membership Registration</p>
                </td>
              </tr>

              <tr>
                <td style='padding:30px;color:#333;font-size:15px;line-height:1.6;'>
                  <p>Dear <strong>{$full_name}</strong>,</p>

                  <p>Thank you for joining <strong>JNU Odisha</strong>.<br>
                  Your application has been <span style='color:green;font-weight:bold;'>submitted successfully</span>.</p>

                  <p><strong>Your Login Credentials:</strong></p>

                  <div style='background:#f9fafc;border:1px solid #e1e5ee;padding:15px;border-radius:6px;'>
                    Username: <strong>{$username}</strong><br>
                    Password: <strong>{$password_plain}</strong>
                  </div>

                  <p style='margin-top:20px;'>
                    You may login once your membership is approved by the admin.
                  </p>

                  <p style='text-align:center;margin:30px 0;'>
                    <a href='{$login_url}' 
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
                  © ".date('Y')." JNU Odisha. All rights reserved.
                </td>
              </tr>

            </table>
          </td>
        </tr>
      </table>
    </div>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: JNU Odisha <no-reply@jnu.com>\r\n";
    $headers .= "Return-Path: no-reply@jnu.com\r\n";

    mail($email, $subject, $message, $headers);

    $this->session->set_flashdata('username', $username);
    $this->session->set_flashdata('password', $password_plain);
    redirect('home/thankyou');
}

}





    // Thank you page
    public function thankyou() {
        $data = [];
        $this->load->view('common/header');
        $this->load->view('thankyou', $data);
        $this->load->view('common/footer');
    }

    public function AllMember() {
		    // $data['members'] = $this->db->get('registrations')->result_array();

        $data['members'] = $this->db
        ->where('is_allowed', 1)
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('AllMember', $data);
        $this->load->view('common/footer');
    }

    public function LifeMember() {
        $data = [];
        $data['members'] = $this->db
        ->where('is_allowed', 1)
        ->where('type', 'life')
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();

        $this->load->view('common/header');
        $this->load->view('LifeMember', $data);
        $this->load->view('common/footer');
    }

    public function AnnualMember() {

        $data = [];
        $data['members'] = $this->db
        ->where('is_allowed', 1)
        ->where('type', 'annual')
        ->order_by('created_at', 'DESC')
        ->get('registrations')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('AnnualMember', $data);
        $this->load->view('common/footer');
    }
	//  public function MemberLogin() {
    //     $data = [];
    //     $this->load->view('common/header');
    //     $this->load->view('MemberLogin', $data);
    //     $this->load->view('common/footer');
    // }

	 public function Souvenir() {
        $data = [];
         $this->load->database();

    // Souvenir Messages
    $data['souvenir_messages'] = $this->db
        ->where('category', 'Souvenir Messages')
        ->order_by('created_at', 'DESC')
        ->get('souvenir')
        ->result();

    // Members Articles
    $data['member_articles'] = $this->db
        ->where('category', 'Members’ Articles')
        ->order_by('created_at', 'DESC')
        ->get('souvenir')
        ->result();
        $this->load->view('common/header');
        $this->load->view('Souvenir', $data);
        $this->load->view('common/footer');
    }

	public function RoadMap() {
        $data = [];
        $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='RoadMap'")->row_array();
        $this->load->view('common/header');
        $this->load->view('RoadMap', $data);
        $this->load->view('common/footer');
    }

	public function ThinkTank() {
        $data = [];
        $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='ThinkTank'")->row_array();
        $this->load->view('common/header');
        $this->load->view('ThinkTank', $data);
        $this->load->view('common/footer');
    }

	public function VikashitaOdisha() {
        $data = [];
         $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='VikashitaOdisha'")->row_array();
        $this->load->view('common/header');
        $this->load->view('VikashitaOdisha', $data);
        $this->load->view('common/footer');
    }
	public function Partnership() {
        $data = [];
                 $data['data'] = $this->db->query("SELECT * FROM pages WHERE slug='Partnership'")->row_array();

        $this->load->view('common/header');
        $this->load->view('Partnership', $data);
        $this->load->view('common/footer');
    }
	public function Gallery() {
        $data = [];
         $data['gallery'] = $this->db
        ->order_by('created_date', 'DESC')
        ->get('gallery')
        ->result_array();
        $this->load->view('common/header');
        $this->load->view('Gallery', $data);
        $this->load->view('common/footer');
    }
	public function Contact()
{
    if ($this->input->server('REQUEST_METHOD') === 'POST') {

        $data = [
            'name'         => $this->input->post('name'),
            'email'        => $this->input->post('email'),
            'phone'        => $this->input->post('phone'),
            'message'      => $this->input->post('message'),
            'created_date' => date('Y-m-d H:i:s')
        ];

        $insert = $this->db->insert('contact', $data);

        if ($insert) {
            $this->session->set_flashdata('success', 'Message sent successfully!');
        } else {
            $this->session->set_flashdata('error', 'Database insert failed!');
        }

        redirect(base_url('home/Contact'));
    }

    $this->load->view('common/header');
    $this->load->view('Contact');
    $this->load->view('common/footer');
}



public function member_login()
{
    if ($this->input->post('submit')) {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $member = $this->db
            ->where('username', $username)
            ->where('password', $password) // for now plain, later hash
            ->where('is_allowed', 1)
            ->get('registrations')
            ->row_array();

        if ($member) {
            // ✅ THIS LINE MUST BE HERE
            $this->session->set_userdata('member_logged_in', true);

            redirect('home/index'); // reload page
        } else {
            $this->session->set_flashdata('error', 'Invalid login details');
            redirect('member-login');
        }
    }

    $this->load->view('common/header');
    $this->load->view('MemberLogin', $data);
    $this->load->view('common/footer');
}


public function member_logout()
{
    // Remove the session
    $this->session->unset_userdata('member_logged_in');
    $this->session->sess_destroy(); // optional, clears everything

    // Redirect to home/index
    redirect('/home/index');
}

    // =========================
    // LOGIN CHECK
    // =========================
    // public function login_check()
    // {
    //     $username = $this->input->post('username');
    //     $password = $this->input->post('password');

        
    //     $user = $this->db
    //         ->where('username', $username)
    //         ->where('is_allowed', 1)
    //         ->get('registrations')
    //         ->row();

    //     if ($user) {

           
    //         if ($user->password === $password) {

    //             // session set
    //             $this->session->set_userdata([
    //                 'member_id'   => $user->id,
    //                 'member_name' => $user->full_name,
    //                 'logged_in'   => TRUE
    //             ]);

              
    //             redirect('thank-you');

    //         } else {
    //             $this->session->set_flashdata('error', 'Wrong password');
    //             redirect('member-login');
    //         }

    //     } else {
    //         $this->session->set_flashdata(
    //             'error',
    //             'Username not found or account not approved'
    //         );
    //         redirect('member-login');
    //     }
    // }
    public function login_check()
{
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    // fetch allowed member
    $user = $this->db
        ->where('username', $username)
        ->where('is_allowed', 1)
        ->get('registrations')
        ->row();

    if ($user && $user->password === $password) {

        // ✅ login success
        $this->session->set_userdata([
            'member_id'   => $user->id,
            'member_name' => $user->full_name,
            'logged_in'   => TRUE
        ]);

        redirect('thank-you');

    }else {

        // load beautiful error page
        $data['message'] = 'Invalid username or password';
        $this->load->view('login_error', $data);
    }
}


    // =========================
    // THANK YOU PAGE
    // =========================
    public function thank_you()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('member-login');
        }
        $this->load->view('common/header');
        $this->load->view('thank_you');
        $this->load->view('common/footer');
    }
public function profile()
{
    if (!$this->session->userdata('logged_in')) {
        redirect('member-login');
    }

    $member_id = $this->session->userdata('member_id');

    $data['member'] = $this->db
        ->where('id', $member_id)
        ->get('registrations')
        ->row();

    if (!$data['member']) {
        show_error('Member not found');
    }

    $this->load->view('common/header');
    $this->load->view('profile', $data); // profile.php
    $this->load->view('common/footer');
}
  public function edit_profile()
    {
        // 🔐 Login check
        if (!$this->session->userdata('logged_in')) {
            redirect('member-login');
        }

        $id = $this->session->userdata('member_id');

        // =====================
        // FORM SUBMIT
        // =====================
        if ($this->input->post()) {

            $updateData = [
                'full_name'                   => $this->input->post('full_name', true),
                'contact_number'              => $this->input->post('contact_number', true),
                'email'                       => $this->input->post('email', true),
                'school'                      => $this->input->post('school', true),
                'centre'                      => $this->input->post('centre', true),
                'current_location'            => $this->input->post('current_location', true),
                'year_of_joining'             => $this->input->post('year_of_joining', true),
                'year_of_passing'             => $this->input->post('year_of_passing', true),
                'degree'                      => $this->input->post('degree', true),
                'deregistered_details'        => $this->input->post('deregistered_details', true),
                'guide_supervisor_engagement' => $this->input->post('guide_supervisor_engagement', true),
            ];
            // =====================
// PROFILE PHOTO UPLOAD
// =====================
if (!empty($_FILES['profile_photo']['name'])) {

    $config['upload_path']   = './uploads/images/profile_photo/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;
    $config['file_name']     = time().'_'.$_FILES['profile_photo']['name'];

    $this->load->library('upload', $config);

    if ($this->upload->do_upload('profile_photo')) {

        $uploadData = $this->upload->data();

        // delete old image
        if (!empty($member->profile_photo) &&
            file_exists('./uploads/images/profile_photo/'.$member->profile_photo)) {
            unlink('./uploads/images/profile_photo/'.$member->profile_photo);
        }

        // save new filename to DB
        $updateData['profile_photo'] = $uploadData['file_name'];

    } else {
        $this->session->set_flashdata('error', $this->upload->display_errors());
        redirect('edit-profile');
    }
}

            

            $this->db->where('id', $id)->update('registrations', $updateData);

            $this->session->set_flashdata('success', 'Profile updated successfully');
            redirect('edit-profile');
        }

        // =====================
        // LOAD MEMBER DATA
        // =====================
        $data['member'] = $this->db
            ->where('id', $id)
            ->get('registrations')
            ->row();

        if (!$data['member']) {
            show_error('Member not found');
        }

        $this->load->view('common/header');
        $this->load->view('edit_profile', $data);
        $this->load->view('common/footer');
    }

public function change_password()
{
    if (!$this->session->userdata('logged_in')) {
        redirect('member-login');
    }

    $id = $this->session->userdata('member_id');

    $data['member'] = $this->db
        ->where('id', $id)
        ->get('registrations')
        ->row();

    // default empty messages
    $data['error_msg'] = '';
    $data['success_msg'] = '';

    if ($this->input->post()) {

        $current = $this->input->post('current_password');
        $new     = $this->input->post('new_password');
        $confirm = $this->input->post('confirm_password');

        // Check current password
        if ($current !== $data['member']->password) {
            $data['error_msg'] = 'Current password is incorrect';
        }
        // Check match
        elseif ($new !== $confirm) {
            $data['error_msg'] = 'New passwords do not match';
        }
        else {
            // Update password
            $this->db->where('id', $id)->update('registrations', [
                'password' => $new
            ]);

            $data['success_msg'] = 'Password updated successfully';
        }
    }

    $this->load->view('common/header');
    $this->load->view('change_password', $data);
    $this->load->view('common/footer');
}


public function check_current_password()
{
    if (!$this->session->userdata('logged_in')) {
        echo json_encode(['status' => 'error']);
        exit;
    }

    $password = $this->input->post('password');
    $id = $this->session->userdata('member_id');

    $user = $this->db->where('id', $id)->get('registrations')->row();

    if ($user && $password === $user->password) {
        echo json_encode(['status' => 'ok']);   // ✅ green tick
    } else {
        echo json_encode(['status' => 'wrong']); // ❌ red cross
    }
    exit;
}

public function forgot_password()
{
    // check login (optional but recommended)
   
    // get correct session id
    $user_id = $this->session->userdata('member_id');

    $data['user'] = null;

    if ($user_id) {
        $query = $this->db->get_where('registrations', ['id' => $user_id]);
        $data['user'] = $query->row(); // contains email
    }

    $this->load->view('common/header');
    $this->load->view('forgot_password', $data);
    $this->load->view('common/footer');
}


public function changepassword($id)
{
    $data['id'] = $id;

    $this->load->view('common/header');
    $this->load->view('choose_new_password', $data);
    $this->load->view('common/footer');
}

public function update_new_password()
{
    $id = $this->input->post('id');
    $new_password = $this->input->post('new_password');
    $confirm_password = $this->input->post('confirm_password');

    if ($new_password != $confirm_password) {
        echo "Password not match";
        return;
    }

$this->db->where('id', $id);
$this->db->update('registrations', ['password' => $new_password]);


    if ($this->db->affected_rows() > 0) {
        echo "Password updated successfully. <a href='".base_url('home/login')."'>Login Now</a>";
    } else {
        echo "Failed to update password";
    }
}




public function send_reset_link()
{
    // Get email from form
    $email = $this->input->post('email');

    // Check if user exists and is allowed
    $user = $this->db->get_where('registrations', ['email' => $email, 'is_allowed' => 1])->row();

    if (!$user) {
        // Email not found or not allowed
        $this->session->set_flashdata('msg', 'Email ID not registered or not allowed');
        redirect('forgot-password');
        return;
    }

    // Create reset link using unique ID (you can use a token for better security)
    $reset_link = base_url('changepassword/' . $user->id);

    // Email content
    $subject = "Password Reset Link";

    $message = "
    <div style='font-family:Arial,sans-serif;background:#f4f6fb;padding:30px 0;'>
      <table width='100%' cellpadding='0' cellspacing='0'>
        <tr>
          <td align='center'>
            <table width='600' cellpadding='0' cellspacing='0' style='background:#ffffff;border-radius:10px;overflow:hidden;'>

              <!-- Header -->
              <tr>
                <td style='background:#ef0548;padding:20px;text-align:center;color:#ffffff;'>
                  <h2 style='margin:0;'>JNU Odisha</h2>
                  <p style='margin:5px 0 0;'>Password Reset</p>
                </td>
              </tr>

              <!-- Body -->
              <tr>
                <td style='padding:30px;color:#333;font-size:15px;line-height:1.6;'>
                  <p>Hello <strong>{$user->full_name}</strong>,</p>
                   <p>Your username is: <strong>{$user->username}</strong></p>
                  <p>We received a request to reset your password. Click the button below to change your password.</p>

                  <p style='text-align:center;margin:30px 0;'>
                    <a href='{$reset_link}' 
                       style='background:#ef0548;color:#ffffff;padding:12px 25px;
                              text-decoration:none;border-radius:6px;font-weight:bold;display:inline-block;'>
                      Change Password
                    </a>
                  </p>

                  <p style='color:#666;font-size:14px;'>
                    If you did not request this, please ignore this email.
                  </p>

                  <p>Regards,<br><strong>JNU Odisha Team</strong></p>
                </td>
              </tr>

              <!-- Footer -->
              <tr>
                <td style='background:#f1f1f1;padding:15px;text-align:center;font-size:12px;color:#777;'>
                  © " . date('Y') . " JNU Odisha. All rights reserved.
                </td>
              </tr>

            </table>
          </td>
        </tr>
      </table>
    </div>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: JNU Odisha <no-reply@jnu.com>\r\n";

    // Send email
    mail($user->email, $subject, $message, $headers);

    // Set success message
    $this->session->set_flashdata('msg', 'Check your email for the reset link');

    // Redirect back to forgot password page
    redirect('forgot-password');
}



public function logout()
{
    $this->session->sess_destroy();
    redirect(base_url());
}
public function view_certificate()
{
    // 🔐 Login check
    if (!$this->session->userdata('logged_in')) {
        redirect('member-login');
    }

    // ✅ Get logged-in member ID
    $member_id = $this->session->userdata('member_id');

    $this->db->select('full_name, contact_number, email, type');
    $this->db->from('registrations');
    $this->db->where('id', $member_id);
    $query = $this->db->get();

    if ($query->num_rows() > 0) {
        $data['reg'] = $query->row();
    } else {
        $data['reg'] = null;
    }

    $this->load->view('view_certificate', $data);
}

public function check_email_exists()
{
    $email = $this->input->post('email');

    $exists = $this->db
        ->where('email', $email)
        ->get('registrations')
        ->num_rows() > 0;

    echo json_encode(['exists' => $exists]);
}



}
