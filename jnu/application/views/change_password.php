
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

/* Hover effect */
.btn-primary:hover {
  background: linear-gradient(135deg, #d9043f, #ef0548);
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(239, 5, 72, 0.45);
}

/* Click effect */
.btn-primary:active {
  transform: translateY(0);
  box-shadow: 0 6px 14px rgba(239, 5, 72, 0.35);
}

/* Focus */
.btn-primary:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(239, 5, 72, 0.3);
}

/* Icon spacing */
.btn-primary i {
  margin-right: 6px;
}
.password-status {
  position: absolute;
  right: -6px !important;
  top: 40px !important;
  font-size: 18px;
  display: none;
}

.password-correct {
  color: #0d6efd; /* blue tick */
}

.password-wrong {
  color: #dc3545; /* red cross */
}
/* eye icon stays inside the input */
.toggle-eye {
  position: absolute;
  right: 29px;
  top: 42px;
  cursor: pointer;
  color: #666;
  z-index: 2;
}

/* move confirm status icon outside */
.confirm-field .password-status {
  right: -25px;   /* push outside the input */
  top: 42px;
}


.toggle-eye:hover {
  color: #000;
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
            <h1>Change <span>Password</span></h1>
          </div>
        </div>

        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('home/')?>index">Home</a></li>
            <li class="breadcrumb-item active">Change Password</li>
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

          <li class="<?= ($this->uri->segment(1) == 'profile') ? 'active' : ''; ?>">
            <a href="<?= base_url('profile'); ?>">
              <i class="fa fa-user"></i> Profile
            </a>
          </li>

          <li class="<?= ($this->uri->segment(1) == 'edit-profile') ? 'active' : ''; ?>">
            <a href="<?= base_url('edit-profile'); ?>">
              <i class="fa fa-edit"></i> Edit Profile
            </a>
          </li>

          <li class="<?= ($this->uri->segment(1) == 'change-password') ? 'active' : ''; ?>">
            <a href="<?= base_url('change-password'); ?>">
              <i class="fa fa-lock"></i> Change Password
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

    <!-- RIGHT CONTENT -->
    <div class="col-md-9">

      <div class="card shadow-lg p-4" style="border-radius:20px;max-width:750px;">

        <h4 class="mb-4 text-center">
          <i class="fa fa-lock"></i> Change Password
        </h4>

 <?php if (!empty($success_msg)): ?>
  <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px;">
    <?= $success_msg; ?>
  </div>
<?php endif; ?>






        <form method="post" id="changePasswordForm">


          <!-- USERNAME + CURRENT PASSWORD -->
          <div class="row">
            <div class="col-md-6 mb-3">
                
              <label class="form-label">Username</label>
              <input type="text"
                     class="form-control"
                     value="<?= $member->username; ?>"
                     readonly>
            </div>

           <div class="col-md-6 mb-3 position-relative">
  <label class="form-label">Current Password</label>

  <input type="password"
         name="current_password"
         id="current_password"
         class="form-control pe-5"
         required>

  <!-- eye icon -->
  <i class="fa fa-eye toggle-eye"
     onclick="togglePassword('current_password', this)"></i>

  <!-- correct/wrong status icon -->
  <span id="password-status" class="password-status"></span>
</div>


          </div>

         <div class="row">
  <!-- NEW PASSWORD -->
  <div class="col-md-6 mb-3 position-relative">
    <label class="form-label">New Password</label>

    <input type="password"
           name="new_password"
           id="new_password"
           class="form-control pe-5"
           required>

    <!-- eye icon -->
    <i class="fa fa-eye toggle-eye"
       onclick="togglePassword('new_password', this)"></i>

    <!-- password rules -->
    <ul id="new-password-rules"
        style="display:none; text-align:left; padding-left:20px; margin-top:6px; font-size:14px;">
      <li id="new-rule-length" style="color:red;">Minimum 8 characters</li>
      <li id="new-rule-lower"  style="color:red;">At least 1 lowercase letter</li>
      <li id="new-rule-upper"  style="color:red;">At least 1 uppercase letter</li>
      <li id="new-rule-number" style="color:red;">At least 1 number</li>
      <li id="new-rule-space"  style="color:red;">No spaces</li>
    </ul>
  </div>

  <!-- CONFIRM NEW PASSWORD -->
  <div class="col-md-6 mb-3 position-relative confirm-field">
    <label class="form-label">Confirm New Password</label>

    <input type="password"
           name="confirm_password"
           id="confirm_password"
           class="form-control pe-5"
           required>

    <!-- eye icon -->
    <i class="fa fa-eye toggle-eye"
       onclick="togglePassword('confirm_password', this)"></i>

    <!-- match status icon -->
    <span id="confirm-status" class="password-status"></span>
  </div>
</div>




          <button type="submit" class="btn btn-primary w-100">
            <i class="fa fa-save"></i> Update Password
          </button>

        </form>

      </div>
    </div>

  </div>
</div>
<script>
// show/hide password
function togglePassword(fieldId, icon) {
  const input = document.getElementById(fieldId);
  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}

const newPasswordInput = document.getElementById('new_password');
const newPasswordRules = document.getElementById('new-password-rules');

newPasswordInput.addEventListener('input', function () {
  const val = this.value;

  // show rules when typing
  newPasswordRules.style.display = val.length > 0 ? 'block' : 'none';

  // rules check
  document.getElementById('new-rule-length').style.color =
      val.length >= 8 ? 'green' : 'red';

  document.getElementById('new-rule-lower').style.color =
      /[a-z]/.test(val) ? 'green' : 'red';

  document.getElementById('new-rule-upper').style.color =
      /[A-Z]/.test(val) ? 'green' : 'red';

  document.getElementById('new-rule-number').style.color =
      /\d/.test(val) ? 'green' : 'red';

  document.getElementById('new-rule-space').style.color =
      !/\s/.test(val) ? 'green' : 'red';
});
</script>


<script>
document.getElementById('current_password').addEventListener('keyup', function () {
  let password = this.value;
  let icon = document.getElementById('password-status');

  if (password.length < 3) {
    icon.style.display = 'none';
    return;
  }

  fetch("<?= base_url('check-current-password'); ?>", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "password=" + encodeURIComponent(password)
  })
  .then(res => res.json())
  .then(data => {
    icon.style.display = 'block';

    if (data.status === 'ok') {
      icon.innerHTML = '<i class="fa fa-check-circle"></i>';
      icon.className = 'password-status password-correct';
    } else {
      icon.innerHTML = '<i class="fa fa-times-circle"></i>';
      icon.className = 'password-status password-wrong';
    }
  });
});
</script>

<script>
const newPass = document.querySelector('[name="new_password"]');
const confirmPass = document.getElementById('confirm_password');
const confirmIcon = document.getElementById('confirm-status');

function validatePasswordRules(password) {
  // at least 1 lowercase, 1 uppercase, 1 digit, no space, min 8 chars
  const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[^\s]{8,}$/;
  return regex.test(password);
}


confirmPass.addEventListener('keyup', function () {
  confirmIcon.style.display = 'block';

  if (
    validatePasswordRules(newPass.value) &&
    newPass.value === confirmPass.value
  ) {
    confirmIcon.innerHTML = '<i class="fa fa-check-circle"></i>';
    confirmIcon.className = 'password-status password-correct';
  } else {
    confirmIcon.innerHTML = '<i class="fa fa-times-circle"></i>';
    confirmIcon.className = 'password-status password-wrong';
  }
});
</script>
<script>
const newPassInput = document.getElementById('new_password');
const helpText = document.getElementById('passwordHelp');

newPassInput.addEventListener('keyup', function () {
  if (validatePasswordRules(this.value)) {
    helpText.style.color = "green";
  } else {
    helpText.style.color = "red";
  }
});
</script>
<script>
document.getElementById('changePasswordForm').addEventListener('submit', function(e) {

  const newPassword = document.getElementById('new_password').value;
  const confirmPassword = document.getElementById('confirm_password').value;
  const currentStatus = document.getElementById('password-status');

  // check current password status
  if (currentStatus.classList.contains('password-wrong')) {
    e.preventDefault();
    alert('Current password is incorrect.');
    document.getElementById('current_password').focus();
    return false;
  }

  // password rule check (8+, upper, lower, number, no space)
  const valid = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[^\s]{8,}$/.test(newPassword);

  if (!valid) {
    e.preventDefault();
    alert('Password must be minimum 8 characters, include uppercase, lowercase, number and no spaces.');
    document.getElementById('new_password').focus();
    return false;
  }

  // confirm match check
  if (newPassword !== confirmPassword) {
    e.preventDefault();
    alert('Confirm password does not match the new password.');
    document.getElementById('confirm_password').focus();
    return false;
  }

});
</script>

