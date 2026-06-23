<style>
.profile-sidebar {
  background: linear-gradient(135deg, #ef0548, #ef0548);
  border-radius: 18px;
  padding: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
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

.profile-menu li a:hover {
  background: rgba(255,255,255,0.25);
  transform: translateX(5px);
}

.profile-menu li.active a {
  background: #fff;
  color: #ef0548;
  font-weight: 600;
}

.btn-primary {
  background: linear-gradient(135deg, #ef0548, #ef0548);
  border: none;
  border-radius: 12px;
  padding: 12px 20px;
  font-size: 16px;
  font-weight: 600;
  letter-spacing: 0.4px;
  transition: all 0.3s ease;
  box-shadow: 0 8px 20px rgba(239, 5, 72, 0.35);
}

.btn-primary:hover {
  background: linear-gradient(135deg, #d9043f, #ef0548);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(239, 5, 72, 0.45);
}

.btn-primary:active {
  transform: translateY(0);
  box-shadow: 0 6px 14px rgba(239, 5, 72, 0.35);
}

.btn-primary:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(239, 5, 72, 0.3);
}

.btn-primary i {
  margin-right: 6px;
}
</style>

<div class="header-gutter home"></div>

<!-- PAGE BANNER -->
<section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-md-6">
        <div class="page-banner__content mb-20">
          <div class="transparent-text">Account</div>
          <div class="page-title">
            <h1>Forgot <span>Password</span></h1>
          </div>
        </div>

        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?= base_url('home/index')?>">Home</a>
            </li>
            <li class="breadcrumb-item active">Forgot Password</li>
          </ol>
        </nav>
      </div>

      <div class="col-md-6">
        <div class="page-banner__media">
          <img src="<?= base_url('uploads/img/page-banner/page-banner.jpg'); ?>" class="img-fluid">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- MAIN CONTENT -->
<div class="container-fluid mt-5">
  <div class="row">

    <!-- LEFT MENU -->
    <div class="col-md-3">
      <div class="profile-sidebar">
        <ul class="profile-menu">

          <li>
            <a href="<?= base_url('profile'); ?>">
              <i class="fa fa-user"></i> Profile
            </a>
          </li>

          <li>
            <a href="<?= base_url('edit-profile'); ?>">
              <i class="fa fa-edit"></i> Edit Profile
            </a>
          </li>

          <li>
            <a href="<?= base_url('change-password'); ?>">
              <i class="fa fa-lock"></i> Change Password
            </a>
          </li>

          <li class="active">
            <a href="<?= base_url('forgot-password'); ?>">
              <i class="fa fa-envelope"></i> Forgot Password
            </a>
          </li>

        </ul>
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="col-md-9">

      <div class="card shadow-lg p-4" style="border-radius:20px;max-width:600px;">

        <h4 class="mb-4 text-center">
          <i class="fa fa-envelope"></i> Reset Password
        </h4>

        <!-- ALERT POPUP -->
        <?php if ($this->session->flashdata('msg')): ?>
        <script>
            alert("<?= $this->session->flashdata('msg'); ?>");
        </script>
        <?php endif; ?>

        <form method="post" action="<?= base_url('home/send_reset_link'); ?>">

         <div class="mb-3">
    <label class="form-label">Registered Email Address</label>
    <input type="email"
           name="email"
           class="form-control"
           placeholder="Enter your registered email"
           required>
</div>


          <button type="submit" class="btn btn-primary w-100">
            <i class="fa fa-paper-plane"></i> Send Reset Link
          </button>

        </form>

      </div>
    </div>

  </div>
</div>
<br>
