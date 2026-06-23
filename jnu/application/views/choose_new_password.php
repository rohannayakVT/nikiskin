<style>
/* Center container vertically & horizontally without touching body */
.password-container {
    display: flex;
    justify-content: center;  /* horizontal center */
    align-items: center;      /* vertical center */
    min-height: 60vh;         /* vertical space */
    padding: 20px;
}

/* Form styling */
form {
    width: 100%;
    max-width: 400px;
    padding: 30px 25px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
}

/* Heading centered */
form h3 {
    color: #004aad;
    margin-bottom: 25px;
    font-size: 24px;
    font-weight: 600;
}

/* Labels */
form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
    text-align: left;
}

/* Inputs */
form input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border 0.3s, box-shadow 0.3s;
}

form input[type="password"]:focus {
    border-color: #004aad;
    box-shadow: 0 0 6px rgba(0, 74, 173, 0.3);
    outline: none;
}

/* Button */
form button {
    width: 100%;
    padding: 12px;
    background-color: #004aad;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}

form button:hover {
    background-color: #003580;
}
.password-wrapper {
    position: relative;
    margin-bottom: 15px;
}

.password-wrapper input {
    width: 100%;
    padding: 10px 40px 10px 10px;
    box-sizing: border-box;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 36px;
    cursor: pointer;
    color: #666;
}

.toggle-password:hover {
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
          <div class="transparent-text">New Password</div>
          <div class="page-title">
            <h1>New <span>Password</span></h1>
          </div>
        </div>

        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="<?= base_url('home/index')?>">Home</a>
            </li>
            <li class="breadcrumb-item active">New Password</li>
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
<!-- Wrap the form in a container div to center it -->
<div class="password-container">
    <form method="post" action="<?= base_url('home/update_new_password'); ?>">
        <h3>Choose New Password</h3>

        <input type="hidden" name="id" value="<?= $id; ?>">

        <!--<div>-->
        <!--    <label>New Password</label>-->
        <!--    <input type="password" name="new_password" required>-->
        <!--</div>-->

        <!--<div>-->
        <!--    <label>Confirm Password</label>-->
        <!--    <input type="password" name="confirm_password" required>-->
        <!--</div>-->
        <!-- New Password -->
<div class="password-wrapper">
    <label>New Password</label>
    <input type="password" name="new_password" id="new_password" required>
    <i class="fa fa-eye toggle-password" onclick="togglePassword('new_password', this)"></i>
</div>

<!-- Confirm Password -->
<div class="password-wrapper">
    <label>Confirm Password</label>
    <input type="password" name="confirm_password" id="confirm_password" required>
    <i class="fa fa-eye toggle-password" onclick="togglePassword('confirm_password', this)"></i>
</div>


        <button type="submit">Update Password</button>
    </form>
</div>
<script>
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
</script>

