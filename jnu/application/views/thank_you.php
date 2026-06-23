<style>
    .thankyou-box {
    background: #fff;
    border-radius: 16px;
    padding: 26px 16px;
    box-shadow: 0 20px 45px rgba(0,0,0,0.08);
   
}

.thankyou-icon {
    font-size: 40px;
}

.btn-border {
    background: transparent;
    border: 2px solid #c0392b;
    color: #c0392b;
}

.btn-border:hover {
    background: #c0392b;
    color: #fff;
}
.thankyou-icon i {
    font-size: 37px;
    color: #ef0548;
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
                    <div class="transparent-text">Thank You</div>
                    <div class="page-title">
                        <h1> Thank You<span></span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Thank You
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
<section class="pt-50 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">

                <div class="thankyou-box text-center wow fadeInUp" data-wow-delay=".3s">
                    
                   <div class="thankyou-icon mb-25">
    <i class="fas fa-praying-hands"></i>
</div>


                    <h2 class="mb-10">Thank You for logging in!</h2>

                    <p class="mb-1">
                        Welcome <strong><?= $this->session->userdata('member_name'); ?></strong>
                    </p>

                    <p class="mb-30">
                        You have successfully logged in.
                    </p>

                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="<?= base_url(); ?>" class="theme-btn btn-sm">
                            Go to Home
                        </a>

                        <a href="<?= base_url('profile'); ?>" class="theme-btn btn-sm btn-border">
                            Profile
                        </a>

                        <!-- <a href="<?= base_url('home/')?>index" class="theme-btn btn-sm btn-red">
                            Logout
                        </a> -->
                    </div>

                </div>

            </div>
        </div>
    </div>
</section>
