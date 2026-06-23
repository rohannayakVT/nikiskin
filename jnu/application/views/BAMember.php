    
<style>
    /* ================================
   Consultation Section
================================ */

.free-consultation {
    background: #f9f9f9;
}

/* Card */
.consultation-box {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

.consultation-box:hover {
    box-shadow: 0 25px 65px rgba(0, 0, 0, 0.12);
}

/* Header */
.contact-form__header .title {
    font-size: 28px;
    font-weight: 700;
}

.contact-form__header p {
    font-size: 15px;
    color: #666;
}

/* ================================
   Form Layout
================================ */

/* Two column row */
.form-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 20px;
}

/* Full width field */
.full-width {
    margin-bottom: 20px;
}

/* Single Field */
.single-personal-info {
    position: relative;
}

/* Inputs */
.single-personal-info input,
.single-personal-info select {
    width: 100%;
    padding: 14px 18px;
    border: 1px solid #e5e5e5;
    border-radius: 6px;
    background: #fff;
    font-size: 15px;
    color: #222;
    transition: all 0.3s ease;
}

/* Placeholder */
.single-personal-info input::placeholder {
    color: #999;
    font-size: 14px;
}

/* Focus */
.single-personal-info input:focus,
.single-personal-info select:focus {
    outline: none;
    border-color: #F34677;
    box-shadow: 0 0 0 3px rgba(243, 70, 119, 0.15);
}

/* Hover */
.single-personal-info input:hover,
.single-personal-info select:hover {
    border-color: #F34677;
}

/* Select fix */
.single-personal-info select {
    cursor: pointer;
}

/* ================================
   Button
================================ */

.theme-btn.btn-red {
    background: #F34677;
    color: #fff;
    padding: 14px 36px;
    border-radius: 6px;
    font-size: 15px;
    border: none;
    transition: all 0.3s ease;
}

.theme-btn.btn-red:hover {
    background: #d93563;
}

/* ================================
   Mobile Responsive
================================ */

@media (max-width: 767px) {

    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .contact-form__header .title {
        font-size: 24px;
    }

    .theme-btn {
        width: 100%;
    }
}
/* ===== Consultation Box Padding Fix ===== */
.consultation-box {
  padding: 20px; /* gap between container & form */
}

/* Inner form spacing */
.contact-form {
  border-radius: 12px;
}

/* ===== Form Row Gap ===== */
.contact-form form .form-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;              /* space between inputs */
  margin-bottom: 22px;   /* space between rows */
}

/* ===== Input Spacing ===== */
.single-personal-info input,
.single-personal-info select {
  width: 100%;
  padding: 14px 18px;
  border-radius: 8px;
  border: 1px solid #e3e3e3;
  font-size: 15px;
}

/* Full width rows */
.single-personal-info.full-width {
  margin-bottom: 22px;
}

/* ===== Button Spacing ===== */
.contact-form button {
  margin-top: 25px;
}

/* ===== Mobile Responsive ===== */
@media (max-width: 767px) {
  .contact-form form .form-row {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .consultation-box {
    padding: 12px;
  }
}
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    width: 100%;
    padding-right: 45px; /* space for image */
}

.toggle-password {
    position: absolute;
    right: 10px;
    top: 10px;
    width: 24px;
    height: 24px;
    cursor: pointer;
}


</style>


    <!-- preloader start -->
    <!-- <div id="preloader">
        <div class="preloader-close">x</div>
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div> -->
    <!-- preloader start -->


    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Become a Member</div>
                    <div class="page-title">
                        <h1>Become <span>JNU Odisha</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Become a Member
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






<!-- free-consultation start -->
<section class="free-consultation pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-9 ">

                <!-- Consultation Box -->
                <div class="consultation-box wow fadeInUp" data-wow-delay=".3s">
                    <div class="contact-form text-center 
                                pt-xl-40 pb-xl-50 
                                pt-md-30 pb-md-40 
                                pt-sm-25 pb-sm-35 
                                pt-xs-20 pb-xs-30 
                                pl-md-40 pr-md-40 
                                pl-sm-30 pr-sm-30 
                                pl-xs-25 pr-xs-25">

                        <!-- Header -->
                        <div class="contact-form__header mb-35">
                            <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
                                <img src="<?= base_url('uploads/')?>/img/home/line.svg" class="img-fluid mr-10" alt="">
                                Become a Member
                            </h6>
                            <h3 class="title color-d_black mb-10">Registration Form</h3>
                            <p class="font-la">Please fill in the details below carefully.</p>
                        </div>

                        <!-- Form -->
<!-- <form method="post" action="<?= base_url('home/register') ?>"> -->
    <form id="registrationForm" method="post" action="<?= base_url('home/register') ?>" enctype="multipart/form-data">

    <!-- Profile Photo Upload -->
<!-- Profile Photo Upload (Avatar left, choose file right) -->
<div class="form-row align-items-center mb-20" style="gap: 10px; flex-wrap: wrap;">
    <div class="single-personal-info text-left" style="flex: 0 0 auto;">
        <label style="display:block; font-weight: 600; margin-bottom: 6px;">Profile Photo</label>
        <img id="profilePreview" src="<?= base_url('uploads/images/noimg.jpg') ?>" 
             style="width: 100px; height: 100px; border-radius: 50%; border: 2px solid #004aad; object-fit: cover;" 
             alt="Profile Photo">
             <span id="profilePhotoError" style="color: red; font-size: 14px; display: none; margin-top: 5px;"></span>

    </div>

    <div class="single-personal-info" style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
        <label for="profilePhoto" class="theme-btn btn-red" 
               style="display: inline-block; padding: 10px 18px; cursor: pointer; font-size: 14px; text-align: center;">
            <i class="fas fa-upload"></i> Choose File
        </label>
        <span id="fileName" style="margin-top: 6px; font-size: 14px; color: #555;">No file chosen</span>
        <input type="file" id="profilePhoto" name="profile_photo" accept="image/*" style="display: none;" required>
    </div>
</div>

    <!-- Row 1 -->
    <div class="form-row">
        <div class="single-personal-info">
            
            <input type="text" name="full_name" placeholder="Full Name" required>
        </div>
        <div class="single-personal-info">
            <input type="tel" id="contact_number" name="contact_number" placeholder="Contact Number" required
                   maxlength="10"
                   pattern="[0-9]{10}"
                   oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10)">
                       <span id="contactError" style="color: red; font-size: 14px; display: none; margin-top: 5px;"></span>

        </div>
    </div>

    <!-- Row 2 -->
    <div class="form-row">
        <!--<div class="single-personal-info">-->
        <!--    <input type="text" name="email" placeholder="Email ID" required>-->
        <!--    <span id="emailError" style="color: red; font-size: 14px; display: none; margin-top: 5px;"></span>-->
        <!--</div>-->
        <div class="single-personal-info">
    <input type="text" name="email" id="email" placeholder="Email ID" required>
    <span id="emailError" style="color:red; display:none;"></span>
</div>


        <div class="single-personal-info">
    <select name="year_of_joining" required>
        <option value="">Year of Joining</option>
        <option value="1990">1990</option>
        <option value="1991">1991</option>
        <option value="1992">1992</option>
        <option value="1993">1993</option>
        <option value="1994">1994</option>
        <option value="1995">1995</option>
        <option value="1996">1996</option>
        <option value="1997">1997</option>
        <option value="1998">1998</option>
        <option value="1999">1999</option>
        <option value="2000">2000</option>
        <option value="2001">2001</option>
        <option value="2002">2002</option>
        <option value="2003">2003</option>
        <option value="2004">2004</option>
        <option value="2005">2005</option>
        <option value="2006">2006</option>
        <option value="2007">2007</option>
        <option value="2008">2008</option>
        <option value="2009">2009</option>
        <option value="2010">2010</option>
        <option value="2011">2011</option>
        <option value="2012">2012</option>
        <option value="2013">2013</option>
        <option value="2014">2014</option>
        <option value="2015">2015</option>
        <option value="2016">2016</option>
        <option value="2017">2017</option>
        <option value="2018">2018</option>
        <option value="2019">2019</option>
        <option value="2020">2020</option>
        <option value="2021">2021</option>
        <option value="2022">2022</option>
        <option value="2023">2023</option>
        <option value="2024">2024</option>
        <option value="2025">2025</option>
        <option value="2026">2026</option>
    </select>
    

</div>
        <!-- <div class="single-personal-info">
            <input type="text" name="school" placeholder="School" required>
        </div> -->
    </div>

    <!-- Row 3 -->
    <div class="form-row">
        <div class="single-personal-info">
            <input type="text" name="school" placeholder="School" required>
        </div>
        <div class="single-personal-info">
            <input type="text" name="centre" placeholder="Centre" required>
        </div>
        <!-- <div class="single-personal-info">
            <input type="number" name="year_of_passing" placeholder="Year of Passing" required>
        </div> -->
    </div>

    <!-- Row 4 -->
    <div class="form-row">
         <!-- <div class="single-personal-info">
            <input type="number" name="year_of_passing" placeholder="Year of Passing" required>
        </div> -->
        <div class="single-personal-info">
    <input type="text" name="year_of_passing" placeholder="Year of Passing" required
           maxlength="4"
           pattern="\d{4}"
           title="Enter 4-digit year"
           oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,4)">
</div>

        <div class="single-personal-info">
            <select name="degree" required>
                <option value="">Select Degree</option>
                <option value="MA">MA</option>
                <option value="MPhil">MPhil</option>
                <option value="PhD">PhD</option>
            </select>
        </div>
        <!-- <div class="single-personal-info">
            <input type="text" name="deregistered_details" placeholder="Deregistered (Year / Semester)" required>
        </div> -->
    </div>
    <!-- row 5 -->
<div class="form-row">
    <div class="single-personal-info">
            <input type="text" name="deregistered_details" placeholder="Deregistered (Year / Semester)" required>
        </div>
         <div class="single-personal-info">
            <input type="text" name="guide_supervisor_engagement" placeholder="Guide / Supervisor & Current Engagement" required>
        </div>
        <!-- <div class="single-personal-info">
            <select name="degree" required>
                <option value="">Select Degree</option>
                <option value="MA">MA</option>
                <option value="MPhil">MPhil</option>
                <option value="PhD">PhD</option>
            </select>
        </div> -->
       <div class="single-personal-info"> 
        <select name="type" required> 
            <option value="">Select Membership type</option> 
            <option value="life">Life Member</option> 
            <option value="annual">Annual Member</option> 
        </select> 
    </div>
          <div class="single-personal-info">
            <input type="text" name="current_location" placeholder="Current Location" required>
        </div>
    </div>
    <!-- Full width -->
    <!-- <div class="single-personal-info full-width">
        <input type="text" name="guide_supervisor_engagement" placeholder="Guide / Supervisor & Current Engagement" required>
    </div> -->

    <!-- <div class="single-personal-info full-width">
        <input type="text" name="current_location" placeholder="Current Location" required>
    </div> -->

    <!-- Login Credentials Title -->
    <div class="contact-form__header text-left mb-15">
        <h6 class="sub-title fw-500 color-red text-uppercase mb-5">
            Login Credentials
        </h6>
    </div>

    <!-- Username & Password -->
    <div class="form-row">
        <div class="single-personal-info">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        
        <!-- <div class="single-personal-info">
            <input type="password" name="password" placeholder="Password" required>
        </div> -->
       <div class="single-personal-info">
    <input type="password" id="password" name="password" placeholder="Password" required>
    <i class="fa fa-eye-slash toggle-password" id="toggleEye" onclick="togglePassword()"></i>

    <ul id="password-rules" style="display:none; text-align:left; padding-left: 20px; margin-top: 5px; font-size: 14px;">
        <li id="rule-length" style="color: red;">Minimum 8 characters</li>
        <li id="rule-lower" style="color: red;">At least 1 lowercase letter</li>
        <li id="rule-upper" style="color: red;">At least 1 uppercase letter</li>
        <li id="rule-number" style="color: red;">At least 1 number</li>
        <li id="rule-special" style="color: red;">At least 1 special character (@$!%*?&)</li>
        <li id="rule-space" style="color: red;">No spaces</li>
    </ul>
</div>


    </div>

    <!-- Submit -->
    <button type="submit" class="theme-btn btn-sm btn-red mt-20">
        Submit Registration <i class="fas fa-angle-double-right"></i>
    </button>

</form>



                    </div>
                </div>
                <!-- Consultation Box End -->

            </div>
        </div>
    </div>
</section>
<!-- free-consultation end -->
<script>
const passwordInput = document.getElementById('password');
const passwordRules = document.getElementById('password-rules');

passwordInput.addEventListener('input', function() {
    const val = passwordInput.value;

    // Show the rules list only when user types
    if(val.length > 0){
        passwordRules.style.display = 'block';
    } else {
        passwordRules.style.display = 'none';
    }

    // Check each rule
    document.getElementById('rule-length').style.color = val.length >= 8 ? 'green' : 'red';
    document.getElementById('rule-lower').style.color = /[a-z]/.test(val) ? 'green' : 'red';
    document.getElementById('rule-upper').style.color = /[A-Z]/.test(val) ? 'green' : 'red';
    document.getElementById('rule-number').style.color = /\d/.test(val) ? 'green' : 'red';
    document.getElementById('rule-special').style.color = /[@$!%*?&]/.test(val) ? 'green' : 'red';
    document.getElementById('rule-space').style.color = !/\s/.test(val) ? 'green' : 'red';
});
</script>

<script>
// Profile photo preview + file name display
const profilePhoto = document.getElementById('profilePhoto');
const profilePreview = document.getElementById('profilePreview');
const fileNameSpan = document.getElementById('fileName');

profilePhoto.addEventListener('change', function(event){
    const file = event.target.files[0];
    if(file){
        // Show selected file name
        fileNameSpan.textContent = file.name;
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e){
            profilePreview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    } else {
        fileNameSpan.textContent = "No file chosen";
        profilePreview.src = "<?= base_url('uploads/images/noimg.jpg') ?>";
    }
});
</script>

// <script>
// document.addEventListener('DOMContentLoaded', function() {
//     const form = document.getElementById('registrationForm');
//     const emailInput = document.querySelector('input[name="email"]');
//     const emailError = document.getElementById('emailError');

//     // Check email: must have @ and end with .com
//     function isValidEmail(email) {
//         const regex = /^[^\s@]+@[^\s@]+\.com$/;
//         return regex.test(email.trim());
//     }

//     // Show error live
//     emailInput.addEventListener('input', function() {
//         const val = emailInput.value.trim();
//         if(val === ""){
//             emailError.style.display = "none";
//         } else if(!isValidEmail(val)){
//             emailError.textContent = "Invalid email! Must contain @ and end with .com";
//             emailError.style.display = "block";
//         } else {
//             emailError.style.display = "none";
//         }
//     });

//     // Form submit validation
//     form.addEventListener('submit', function(e) {
//         const val = emailInput.value.trim();
//         if(val === "" || !isValidEmail(val)){
//             emailError.textContent = "Invalid email! Must contain @ and end with .com";
//             emailError.style.display = "block";
//             e.preventDefault(); // stop form submission
//         }
//     });
// });
// </script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registrationForm');
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('emailError');

    let emailExists = false; // track DB result
    let ajaxTimer = null;

    // Email format check
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.com$/;
        return regex.test(email.trim());
    }

    // Live validation
    emailInput.addEventListener('input', function () {

        clearTimeout(ajaxTimer);

        const email = emailInput.value.trim();

        // Empty → hide error
        if (email === '') {
            emailError.style.display = 'none';
            emailExists = false;
            return;
        }

        // Format error
        if (!isValidEmail(email)) {
            emailError.textContent = 'Invalid email! Must contain @ and end with .com';
            emailError.style.display = 'block';
            emailExists = false;
            return;
        }

        // 🔄 Check database (AJAX) after short delay
        ajaxTimer = setTimeout(function () {

            fetch("<?= base_url('home/check_email_exists'); ?>", {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'email=' + encodeURIComponent(email)
            })
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    emailError.textContent = 'This email is already registered';
                    emailError.style.display = 'block';
                    emailExists = true;
                } else {
                    emailError.style.display = 'none';
                    emailExists = false;
                }
            });

        }, 400); // debounce

    });

    // Submit validation
    form.addEventListener('submit', function (e) {

        const email = emailInput.value.trim();

        if (email === '' || !isValidEmail(email)) {
            emailError.textContent = 'Invalid email! Must contain @ and end with .com';
            emailError.style.display = 'block';
            e.preventDefault();
            return;
        }

        if (emailExists) {
            emailError.textContent = 'This email is already registered';
            emailError.style.display = 'block';
            e.preventDefault();
            return;
        }
    });

});
</script>

<div class="single-personal-info">
    <input type="tel" id="contact_number" name="contact_number" placeholder="Contact Number" required
           maxlength="10"
           pattern="[0-9]{10}">
    <span id="contactError" style="color: red; font-size: 14px; display: none; margin-top: 5px;"></span>
</div>

<script>
const contactInput = document.getElementById('contact_number');
const contactError = document.getElementById('contactError');

contactInput.addEventListener('input', function() {
    // Remove non-digit characters and limit to 10 digits
    this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);

    // Show error if less than 10 digits
    if(this.value.length > 0 && this.value.length < 10){
        contactError.textContent = "Contact number must be 10 digits.";
        contactError.style.display = "block";
    } else {
        contactError.style.display = "none";
    }
});

// Optional: also check on form submit
document.getElementById('registrationForm').addEventListener('submit', function(e){
    if(contactInput.value.length !== 10){
        contactError.textContent = "Contact number must be exactly 10 digits.";
        contactError.style.display = "block";
        e.preventDefault(); // stop form submission
    }
});
</script>
<script>
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const profilePhotoInput = document.getElementById('profilePhoto');
    const profilePhotoError = document.getElementById('profilePhotoError');

    if (!profilePhotoInput.files || profilePhotoInput.files.length === 0) {
        e.preventDefault(); // stop form submission
        profilePhotoError.textContent = "Please choose a profile photo.";
        profilePhotoError.style.display = "block";
        // Add a little shake or highlight to label so user notices
        const label = document.querySelector('label[for="profilePhoto"]');
        label.style.border = "2px solid red";
        setTimeout(() => { label.style.border = ""; }, 2000);
        return false;
    } else {
        profilePhotoError.style.display = "none";
    }
});
</script>
<script>
function togglePassword() {
    var passwordInput = document.getElementById("password");
    var eyeIcon = document.getElementById("toggleEye");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.src = "eye-open.png";   // image when password is visible
    } else {
        passwordInput.type = "password";
        eyeIcon.src = "eye-close.png";  // image when password is hidden
    }
}
</script>
<script>
$('#email').on('keyup', function () {

    let email = $(this).val();

    if (email.length < 5) {
        $('#emailError').hide();
        return;
    }

    $.ajax({
        url: "<?= base_url('home/check_email_exists'); ?>",
        type: "POST",
        data: { email: email },
        dataType: "json",
        success: function (response) {
            if (response.exists) {
                $('#emailError').text('This email is already registered').show();
            } else {
                $('#emailError').hide();
            }
        }
    });
});
</script>


