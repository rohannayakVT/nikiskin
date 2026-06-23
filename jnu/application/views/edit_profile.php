  <style>
        .profile-sidebar {
  background: linear-gradient(135deg, #ef0548, #ef0548);
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.mt-10 {
  margin-top: 10px;
}


.profile-menu {
  list-style: none;
  padding: 0;
  margin: 0;
}

.profile-menu li {
  margin-bottom: 12px;
}

.profile-menu li a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 16px;
  border-radius: 12px;
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.profile-menu li a i {
  font-size: 18px;
  width: 22px;
}

/* Hover */
.profile-menu li a:hover {
  background: rgba(255,255,255,0.25);
  transform: translateX(5px);
}

/* Active menu */
.profile-menu li.active a {
  background: #fff;
  color: #ef0548;
  font-weight: 600;
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.profile-menu li.active a i {
  color: #ef0548;
}
/* name photo designation */
.profile-header-info {
  display: flex;
  flex-direction: column;
}

.name-badge {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap; /* mobile friendly */
}

.name-badge h3 {
  margin: 0;
  font-size: 26px;
  font-weight: 600;
  color: #2c2c2c;
}

.name-badge .badge {
  margin-top: 2px;
  white-space: nowrap;
}

.profile-header {
  display: flex;
  align-items: center;
  gap: 25px;
  padding: 25px;
  background: #fff;
  border-radius: 20px;
  box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.profile-header img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 50%;
  border: 5px solid #ef0548;
  box-shadow: 0 8px 20px rgba(240,143,163,0.4);
}

.profile-header h3 {
  margin: 0;
  font-size: 26px;
  font-weight: 600;
  color: #2c2c2c;
}

.profile-header .badge {
  display: inline-block;
  margin-top: 6px;
  padding: 6px 14px;
  font-size: 12px;
  font-weight: 600;
  border-radius: 20px;
  background: linear-gradient(135deg, #ef0548, #ef0548);
  color: #fff;
  letter-spacing: 0.5px;
}

.profile-header p {
  margin-top: 10px;
  font-size: 14px;
  color: #777;
}

/* card icon */
.info-card {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 18px 22px;
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.06);
  transition: all 0.3s ease;
}

.info-card:hover {
  /* transform: translateY(-4px); */
  box-shadow: 0 14px 35px rgba(0,0,0,0.10);
}

.info-icon {
  width: 56px;
  height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, #ef0548, #ef0548);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 22px;
  flex-shrink: 0;
}

.info-label {
  font-size: 12px;
  font-weight: 600;
  color: #9a9a9a;
  text-transform: uppercase;
  letter-spacing: 0.6px;
}

.info-content h6 {
  margin-top: 6px;
  font-size: 16px;
  font-weight: 600;
  color: #2c2c2c;
}
/* Center action button */
.profile-action {
  display: flex;
  justify-content: center;
  margin-top: 40px;
}

/* Update Profile button style */
.btn-update-profile {
  background: linear-gradient(135deg, #05213f, #05213f);
  color: #fff;
  border: none;
  border-radius: 30px;
  padding: 12px 36px;
  font-size: 15px;
  font-weight: 600;
  letter-spacing: 0.4px;
  box-shadow: 0 10px 25px rgba(239, 5, 72, 0.35);
  transition: all 0.3s ease;
}

/* Hover effect */
.btn-update-profile:hover {
  background: linear-gradient(135deg, #d9043f, #ef0548);
  transform: translateY(-2px);
  box-shadow: 0 14px 35px rgba(239, 5, 72, 0.45);
  color: #fff;
}

/* Focus fix */
.btn-update-profile:focus {
  outline: none;
  box-shadow: 0 0 0 0.2rem rgba(239, 5, 72, 0.35);
}


        </style>
  <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Edit Profile</div>
                    <div class="page-title">
                        <h1>Edit Profile</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index"">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Edit Profile
                        </li>
                    </ol>
                </nav>
            </div>

            <div class="col-md-6">
                <div class="page-banner__media mt-xs-30 mt-sm-40">
                    <img src="<?= base_url('uploads/')?>/img/page-banner/page-banner-start.svg" class="img-fluid start" alt="">
                    <img src="<?= base_url('uploads/')?>/img/page-banner/page-banner.jpg" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid mt-5">
  <div class="row">

    <!-- LEFT MENU -->
    <div class="col-md-3">
      <div class="profile-sidebar">
        <ul class="profile-menu">
          <li class="<?= ($this->uri->segment(1) == 'profile') ? 'active' : ''; ?>">
            <a href="<?= base_url('profile'); ?>">
              <i class="fa fa-user"></i>
              <span>Profile</span>
            </a>
          </li>

          <li class="<?= ($this->uri->segment(1) == 'edit-profile') ? 'active' : ''; ?>">
            <a href="<?= base_url('edit-profile'); ?>">
              <i class="fa fa-edit"></i>
              <span>Edit Profile</span>
            </a>
          </li>

          <li>
            <a href="<?= base_url('change-password'); ?>">
              <i class="fa fa-lock"></i>
              <span>Change Password</span>
            </a>
          </li>
           <li class="<?= ($this->uri->segment(1) == 'forgot-password') ? 'active' : ''; ?>">
            <a href="<?= base_url('forgot-password'); ?>">
              <i class="fa fa-lock"></i> Forgot Password
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- CONTENT -->
    <div class="col-md-9">
      <div class="card shadow-lg p-4" style="border-radius:20px;">
        <!-- Profile Photo Upload -->
<form method="post" action="<?= base_url('edit-profile'); ?>" enctype="multipart/form-data">

  <div class="d-flex align-items-center mt-4 mb-4">
    
    <!-- Preview -->
    <div class="me-3">
      <img id="profilePreviewUpload"
           src="<?= !empty($member->profile_photo) 
                  ? base_url('uploads/images/profile_photo/'.$member->profile_photo) 
                  : base_url('uploads/images/noimg.jpg'); ?>"
           style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid #ef0548;">
    </div>

    <!-- Choose File -->
    <div>
      <label class="fw-bold mb-1">Update Profile Photo</label>
      <input type="file"
             name="profile_photo"
             class="form-control"
             accept="image/*"
             onchange="previewProfilePhoto(event)">
    </div>

  </div>


        <!-- TOP HEADER -->
        <!-- <div class="profile-header">
          <img src="<?= base_url('uploads/images/noimg.jpg'); ?>" alt="Profile">

          <div class="profile-header-info">
            <div class="name-badge">
              <h3><?= $member->full_name; ?></h3>

              <span class="badge badge-type <?= $member->type; ?>">
                <i class="fa fa-id-badge"></i> <?= strtoupper($member->type); ?> MEMBER
              </span>
            </div>

            <p><?= ucfirst($member->degree); ?> | <?= $member->school; ?></p>
          </div>
        </div> -->

        <hr>

        <!-- EDIT FORM -->
        <!-- <form method="post" action="<?= base_url('edit-profile'); ?>"> -->

        <div class="row mt-10">

          <!-- Full Name -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-user"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Full Name</span>
                <input type="text" name="full_name"
                       class="form-control mt-1"
                       value="<?= $member->full_name; ?>" required>
              </div>
            </div>
          </div>

          <!-- Contact -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-phone"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Contact Number</span>
                <input type="text" name="contact_number"
                       class="form-control mt-1"
                       value="<?= $member->contact_number; ?>">
              </div>
            </div>
          </div>

          <!-- Email -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-envelope"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Email ID</span>
                <input type="email" name="email"
                       class="form-control mt-1"
                       value="<?= $member->email; ?>">
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-calendar"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Year of Joining</span>
                <input type="text" name="year_of_joining"
                       class="form-control mt-1"
                       value="<?= $member->year_of_joining; ?>">
              </div>
            </div>
          </div>

          <!-- School -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-university"></i></div>
              <div class="info-content w-100">
                <span class="info-label">School</span>
                <input type="text" name="school"
                       class="form-control mt-1"
                       value="<?= $member->school; ?>">
              </div>
            </div>
          </div>

          <!-- Centre -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-building"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Centre</span>
                <input type="text" name="centre"
                       class="form-control mt-1"
                       value="<?= $member->centre; ?>">
              </div>
            </div>
          </div>

           <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-graduation-cap"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Year of Passing</span>
                <input type="text" name="year_of_passing"
                       class="form-control mt-1"
                       value="<?= $member->year_of_passing; ?>">
              </div>
            </div>
          </div>

           <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-certificate"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Degree</span>
                <input type="text" name="degree"
                       class="form-control mt-1"
                       value="<?= $member->degree; ?>">
              </div>
            </div>
          </div>

           <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-ban"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Deregistered (Year / Semester)</span>
                <input type="text" name="deregistered_details"
                       class="form-control mt-1"
                       value="<?= $member->deregistered_details; ?>">
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-user-tie"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Guide / Supervisor & Engagement</span>
                <input type="text" name="guide_supervisor_engagement"
                       class="form-control mt-1"
                       value="<?= $member->guide_supervisor_engagement; ?>">
              </div>
            </div>
          </div>

          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-id-card"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Membership Type</span>
                <input type="text" name="type"
                       class="form-control mt-1"
                       value="<?= $member->type; ?>">
              </div>
            </div>
          </div>

          <!-- Current Location -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-map-marker-alt"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Current Location</span>
                <input type="text" name="current_location"
                       class="form-control mt-1"
                       value="<?= $member->current_location; ?>">
              </div>
            </div>
          </div>

          <!-- Username (LOCKED) -->
          <div class="col-md-6 mb-4">
            <div class="info-card">
              <div class="info-icon"><i class="fa fa-user-circle"></i></div>
              <div class="info-content w-100">
                <span class="info-label">Username</span>
                <input type="text"
                       class="form-control mt-1"
                       value="<?= $member->username; ?>"
                       readonly>
              </div>
            </div>
          </div>

        </div>

        <!-- SAVE BUTTON -->
       <div class="profile-action">
  <button type="submit" class="btn btn-update-profile">
    <i class="fa fa-save"></i> Update Profile
  </button>
</div>



        </form>

      </div>
    </div>

  </div>
</div>
<script>
function previewProfilePhoto(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('profilePreviewUpload').src = reader.result;
    };
    reader.readAsDataURL(file);
}
</script>


