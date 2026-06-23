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
.btn-view-certificate {
  margin-left: auto;
  background: #ef0548;
  color: #fff;
  padding: 10px 16px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-view-certificate:hover {
  background: #c9043c;
  color: #fff;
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
                    <div class="transparent-text">Profile</div>
                    <div class="page-title">
                        <h1>Profile</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Profile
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

      <li class="<?= ($this->uri->segment(1) == 'change-password') ? 'active' : ''; ?>">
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

    <!-- PROFILE CONTENT -->
    <div class="col-md-9">
      <div class="card shadow-lg p-4" style="border-radius:20px;">

        <!-- TOP HEADER -->
     <div class="profile-header">
  <img 
    src="<?= !empty($member->profile_photo) 
        ? base_url('uploads/images/profile_photo/'.$member->profile_photo) 
        : base_url('uploads/images/noimg.jpg'); ?>" 
    alt="Profile"
    style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:2px solid #ccc;"
  >

  <div class="profile-header-info">
    <div class="name-badge">
      <h3><?= $member->full_name; ?></h3>

      <span class="badge badge-type <?= $member->type; ?>">
        <i class="fa fa-id-badge"></i> <?= strtoupper($member->type); ?> MEMBER
      </span>
    </div>

    <p>
      <?= ucfirst($member->degree); ?> |
      <?= $member->school; ?>
    </p>
  </div>
  <!-- <a href="#" target="_blank" class="btn-view-certificate">
  <i class="fa fa-file-pdf-o"></i> View Certificate
</a> -->
    <a href="<?php echo site_url('home/view_certificate'); ?>" class="btn-view-certificate"> <i class="fa fa-file-pdf-o"></i>View Certificate</a>


</div>




        <hr>

        <!-- DETAILS GRID -->
<div class="row mt-10">

  <!-- Full Name -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-user"></i></div>
      <div class="info-content">
        <span class="info-label">Full Name</span>
        <h6><?= $member->full_name; ?></h6>
      </div>
    </div>
  </div>

  <!-- Contact Number -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-phone"></i></div>
      <div class="info-content">
        <span class="info-label">Contact Number</span>
        <h6><?= $member->contact_number; ?></h6>
      </div>
    </div>
  </div>

  <!-- Email -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-envelope"></i></div>
      <div class="info-content">
        <span class="info-label">Email ID</span>
        <h6><?= $member->email; ?></h6>
      </div>
    </div>
  </div>

  <!-- Year of Joining -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-calendar"></i></div>
      <div class="info-content">
        <span class="info-label">Year of Joining</span>
        <h6><?= $member->year_of_joining; ?></h6>
      </div>
    </div>
  </div>

  <!-- School -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-university"></i></div>
      <div class="info-content">
        <span class="info-label">School</span>
        <h6><?= $member->school; ?></h6>
      </div>
    </div>
  </div>

  <!-- Centre -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-building"></i></div>
      <div class="info-content">
        <span class="info-label">Centre</span>
        <h6><?= $member->centre ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

  <!-- Year of Passing -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-graduation-cap"></i></div>
      <div class="info-content">
        <span class="info-label">Year of Passing</span>
        <h6><?= $member->year_of_passing ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

  <!-- Degree -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-certificate"></i></div>
      <div class="info-content">
        <span class="info-label">Degree</span>
        <h6><?= $member->degree; ?></h6>
      </div>
    </div>
  </div>

  <!-- Deregistered -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-ban"></i></div>
      <div class="info-content">
        <span class="info-label">Deregistered (Year / Semester)</span>
        <h6><?= $member->deregistered_details ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

  <!-- Guide / Supervisor -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-user-tie"></i></div>
      <div class="info-content">
        <span class="info-label">Guide / Supervisor & Engagement</span>
        <h6><?= $member->guide_supervisor_engagement ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

  <!-- Membership Type -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-id-card"></i></div>
      <div class="info-content">
        <span class="info-label">Membership Type</span>
        <h6><?= ucfirst($member->type); ?></h6>
      </div>
    </div>
  </div>

  <!-- Current Location -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-map-marker-alt"></i></div>
      <div class="info-content">
        <span class="info-label">Current Location</span>
        <h6><?= $member->current_location ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

  <!-- Username -->
  <div class="col-md-6 mb-4">
    <div class="info-card">
      <div class="info-icon"><i class="fa fa-user-circle"></i></div>
      <div class="info-content">
        <span class="info-label">Username</span>
        <h6><?= $member->username ?: 'N/A'; ?></h6>
      </div>
    </div>
  </div>

</div>


      </div>
    </div>

  </div>
</div>
