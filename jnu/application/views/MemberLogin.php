 
<style>
    .login-box {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.08);
}

.single-personal-info input {
  width: 100%;
  padding: 14px 18px;
  border-radius: 8px;
  border: 1px solid #e3e3e3;
  font-size: 15px;
}

.single-personal-info input:focus {
  border-color: #c0392b;
  box-shadow: 0 0 0 3px rgba(192,57,43,0.08);
}

.login-options {
  font-size: 14px;
}

.forgot-password {
  font-size: 14px;
  color: #c0392b;
}

.forgot-password:hover {
  text-decoration: underline;
}
/* ===== Outer spacing between container & login box ===== */
.member-login .login-box {
  padding: 18px;
}

/* ===== Inner form spacing ===== */
.member-login .login-form {
  border-radius: 14px;
}

/* ===== Input spacing ===== */
.member-login .single-personal-info {
  margin-bottom: 22px;   /* vertical gap between fields */
}

/* ===== Input field padding ===== */
.member-login .single-personal-info input {
  width: 100%;
  padding: 14px 18px;
  border-radius: 8px;
  border: 1px solid #e3e3e3;
  font-size: 15px;
}

/* ===== Login options spacing ===== */
.member-login .login-options {
  margin-top: 10px;
  margin-bottom: 28px;
}

/* ===== Button spacing ===== */
.member-login button {
  margin-top: 8px;
}

/* ===== Mobile optimization ===== */
@media (max-width: 767px) {
  .member-login .login-box {
    padding: 12px;
  }

  .member-login .single-personal-info {
    margin-bottom: 18px;
  }
}
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    width: 100%;
    padding-right: 40px;
}

.password-wrapper .toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #666;
    cursor: pointer;
}
.alert-danger {
    background: rgba(192,57,43,0.08);
    border: 1px solid rgba(192,57,43,0.25);
    color: #c0392b;
    padding: 12px 15px;
    border-radius: 8px;
    font-size: 14px;
}

</style>

</head>


    <!-- offcanvas-overlay -->
    <!-- header end -->

    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Member Login</div>
                    <div class="page-title">
                        <h1>Member  <span>Login</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Member Login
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

    <!-- page-banner end -->



<section class="member-login pt-120 pb-120 overflow-hidden">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-5 col-lg-6 col-md-8 col-12">

        <div class="login-box wow fadeInUp" data-wow-delay=".3s">
          <div class="login-form text-center
                      pt-xl-45 pb-xl-50
                      pt-md-35 pb-md-40
                      pt-sm-30 pb-sm-35
                      pt-xs-25 pb-xs-30
                      pl-md-40 pr-md-40
                      pl-sm-30 pr-sm-30
                      pl-xs-25 pr-xs-25">

            <!-- Header -->
            <div class="login-form__header mb-35">
              <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
                <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
                Member Login
              </h6>
              <h3 class="title color-d_black mb-10">
                Alumni Association of JNU
              </h3>
              <p class="font-la">
                Login using your registered credentials
              </p>
            </div>

            <!-- Form -->
            <?php if (!empty($error)): ?>
    <div class="alert alert-danger text-center mb-20">
        <?= $error ?>
    </div>
<?php endif; ?>

        <form method="post" action="<?= base_url('login-check'); ?>">

  <div class="single-personal-info mb-20">
    <input type="text" name="username" placeholder="Enter Username" required>
  </div>

  <div class="single-personal-info mb-20 password-wrapper">
    <input type="password" id="password" name="password" placeholder="Enter Password" required>
        <i class="fa fa-eye-slash toggle-password"
       onclick="togglePassword('password', this)">
    </i>

  </div>

  <div class="login-options mb-25 d-flex justify-content-between align-items-center">
   <label class="forgot-password">
    <a href="<?= base_url('forgot-password'); ?>" style="text-decoration: none; color: #007bff;">Forgot Password?</a>
</label>

    <!-- <a href="#" class="forgot-password">Change Password -->
  </div>

  <button type="submit" class="theme-btn btn-sm btn-red w-100">
    Login <i class="fas fa-sign-in-alt"></i>
  </button>

</form>



            <div class="login-footer mt-30">
              <p class="font-la">
                Not a member?
                <a href="<?= base_url('home/')?>BAMember" class="color-red fw-500">
                  Register Now
                </a>
              </p>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>


<?php if ($this->session->flashdata('error')): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    Swal.fire({
        icon: 'error',
        title: 'Login Failed',
        text: <?= json_encode($this->session->flashdata('error')); ?>
    });
});
</script>
<?php 
$this->session->keep_flashdata('error'); // optional: keeps it for next request
?>
<?php endif; ?>
<script>
function togglePassword(inputId, icon) {
    var passwordInput = document.getElementById(inputId);

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    } else {
        passwordInput.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}
</script>















