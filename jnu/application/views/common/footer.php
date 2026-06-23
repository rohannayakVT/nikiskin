<style>
    #scrollUp {
    right: 20px;
    bottom: 20px;
    width: 45px;
    height: 45px;
    line-height: 45px;
    text-align: center;
    background: #ff3b3b;
    color: #fff;
    border-radius: 50%;
    font-size: 18px;
}

</style>
<?php
$member = null;

// Check if logged in
if ($this->session->userdata('logged_in') && $this->session->userdata('member_id')) {
    $ci =& get_instance();
    $ci->load->database();

    $member = $ci->db
        ->where('id', $this->session->userdata('member_id'))
        ->get('registrations')
        ->row();
}
?>

<!-- footer start -->
<footer class="footer-1 footer-3 overflow-hidden" style="background-image: url(<?= base_url('assets/img/footer/footer-bg-3.png'); ?>);">
    <div class="overly"><div class="container"></div></div>

    <div class="container">
        <div class="row justify-content-between">

            <!-- ABOUT AAJO -->
            <div class="col-md-6 col-xl-3">
                <div class="single-footer-wid widget-description">
                    <a href="<?= base_url(); ?>" class="d-block mb-30 mb-xs-20">
                        <img src="<?= base_url('uploads/images/logo2.png'); ?>" class="img-fluid" alt="" style="height: 110px; width: 339px;">
                    </a>

                    <div class="description font-la color-white mb-40 mb-sm-30 mb-xs-25">
                        <p>
                            The Alumni Association of Jawaharlal Nehru University, Odisha (AAJO)
                            strengthens lifelong bonds among alumni while supporting the academic,
                            social, and cultural growth of the university.
                        </p>
                    </div>
                </div>
            </div>

            <!-- QUICK LINKS -->
            <div class="col-md-6 col-xl-2">
                <div class="single-footer-wid pl-xl-10 pl-50">
                    <h4 class="wid-title mb-30 color-white">Quick Links</h4>
                    <ul>
                        <li><a href="<?= base_url('home/')?>about"><i class="fas fa-angle-right me-2"></i>About Us</a></li>
                        <li><a href="<?= base_url('home/')?>Presidents"><i class="fas fa-angle-right me-2"></i>Presidents</a></li>
                        <li><a href="<?= base_url('home/')?>Souvenir"><i class="fas fa-angle-right me-2"></i>Souvenir</a></li>
                        <li><a href="<?= base_url('home/')?>Gallery"><i class="fas fa-angle-right me-2"></i>Gallery</a></li>
                        <li><a href="<?= base_url('home/')?>Achievement"><i class="fas fa-angle-right me-2"></i>Our Achievement</a></li>
                        <li><a href="<?= base_url('home/')?>Contact"><i class="fas fa-angle-right me-2"></i>Contact Us</a></li>
                    </ul>
                </div>
            </div>

            <!-- MEMBER LOGIN / WELCOME -->
            <div class="col-md-6 col-xl-4">
                <div class="single-footer-wid pl-xl-10 pl-65 pr-50 pr-xl-30">

                 <?php if ($member): ?>
    <div class="d-flex align-items-center mb-15">
        <img 
            src="<?= !empty($member->profile_photo)
                ? base_url('uploads/images/profile_photo/'.$member->profile_photo)
                : base_url('uploads/images/noimg.jpg'); ?>"
            alt="Profile"
            class="me-3"
            style="width:48px;height:48px;border-radius:50%;object-fit:cover;"
        >

        <div class="lh-sm">
            <h6 class="mb-1 color-white fw-600">
                Welcome, <span class="text-etBlue"><?= htmlspecialchars($member->full_name); ?></span>
            </h6>

            <span class="badge bg-primary text-uppercase" style="font-size:11px;">
                <?= htmlspecialchars($member->type); ?> Member
            </span>
        </div>
    </div>

    <div class="d-flex gap-2 mt-10">
        <a href="<?= base_url('profile'); ?>" class="theme-btn btn-blue btn-sm fw-600">
            <i class="fas fa-user-circle me-1"></i> Profile
        </a>

        <a href="<?= base_url('home/member_logout'); ?>" class="theme-btn btn-red btn-sm fw-600">
            <i class="fas fa-sign-out-alt me-1"></i> Logout
        </a>
    </div>


                    <?php else: ?>

    <!-- LOGIN FORM -->
    <h4 class="wid-title mb-20 color-white">
        Member <span class="text-etBlue">Login</span>
    </h4>

    <!-- ERROR MESSAGE -->
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger py-2 mb-15">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

        <form action="<?= base_url('login-check'); ?>" method="POST" class="footer-login-form">
        <div class="input-group mb-15 position-relative">
            <input type="text" name="username" placeholder="User Name" required>
            <i class="fas fa-user"></i>
        </div>

        <div class="input-group mb-15 position-relative">
            <input type="password" name="password" placeholder="Password" required>
            <i class="fas fa-key"></i>
        </div>

        <button type="submit" name="submit" class="theme-btn btn-red btn-sm fw-600">
            Login <i class="fas fa-angle-double-right"></i>
        </button>
    </form>

<?php endif; ?>


                </div>
            </div>

            <!-- LOCATION -->
            <div class="col-md-6 col-xl-3">
                <div class="single-footer-wid">
                    <h4 class="wid-title mb-30 color-white">Association Location</h4>
                    <iframe src="https://www.google.com/maps?q=Jawaharlal%20Nehru%20University%20New%20Delhi&output=embed"
                            style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        </div>
    </div>

    <!-- FOOTER BOTTOM -->
    <div class="footer-bottom overflow-hidden mt-20 mt-sm-15 mt-xs-10">
        <div class="container">
            <div class="footer-bottom-content d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="coppyright text-center text-md-start">
                    © 2026 <a href="<?= base_url(); ?>">AAJO</a> | Alumni Association of JNU, Odisha. All Rights Reserved
                </div>

                <!--<div class="footer-bottom-list last_no_bullet">-->
                <!--    <ul>-->
                <!--        <li><a href="#">Terms & Conditions</a></li>-->
                <!--        <li><a href="#">Privacy Policy</a></li>-->
                <!--    </ul>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</footer>
<!-- ====================================== -->
<script src="<?= base_url('assets/') ?>js/jquery.min.js"></script>
<script src="<?= base_url('assets/') ?>js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/') ?>js/jquery.easing.js"></script>
<script src="<?= base_url('assets/') ?>js/slick.min.js"></script>
<!--<script src="<?= base_url('assets/') ?>js/scrollUp.min.js"></script>-->
<script src="<?= base_url('assets/') ?>js/counterup.min.js"></script>
<script src="<?= base_url('assets/') ?>js/jquery.sticky-kit.js"></script>
<script src="<?= base_url('assets/') ?>js/magnific-popup.min.js"></script>
<script src="<?= base_url('assets/') ?>js/jquery.easypiechart.min.js"></script>
<script src="<?= base_url('assets/') ?>js/jquery.waypoints.min.js"></script>
<script src="<?= base_url('assets/') ?>js/wow.min.js"></script>

<!-- IMPORTANT: this file controls mobile menu -->
<script src="<?= base_url('assets/') ?>js/active.js"></script>
<script>
$(function () {
    $.scrollUp({
        scrollDistance: 10,   // show almost immediately when scrolling
        animation: 'fade',
        scrollSpeed: 500,
        animationSpeed: 200,
        scrollText: '<i class="fas fa-angle-up"></i>'
    });
});
</script>


