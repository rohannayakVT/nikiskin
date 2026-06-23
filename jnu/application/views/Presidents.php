<style>
  .team-social {
    margin-top: 15px;
}

.team-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    background-color: #f2f2f2;   /* light background */
    color: #000;

    border-radius: 50%;          /* circle shape */
    margin: 0 6px;

    font-size: 15px;
    transition: all 0.3s ease;
}

.team-social a:hover {
    background-color: #ff3d00;   /* hover background */
    color: #fff;
}


    </style>
    <div class="offcanvas-overlay"></div>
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
                    <div class="transparent-text">Presidents</div>
                    <div class="page-title">
                        <h1>Presidents <span>JNU Odisha</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Presidents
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


<div style="display: flex;justify-content: center; align-items: center; padding-top: 30px; ">
    <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="<?= base_url('uploads/')?>/img/home/line.svg" class="img-fluid mr-10" alt="">
             Our Presidents
          </h6>
</div>


<!-- presidents-area start -->
<section class="presidents pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-115 overflow-hidden">
    <div class="container">
       <div class="row mb-minus-30">

    <?php if (!empty($presidents)): ?>
        <?php foreach ($presidents as $p): ?>

            <div class="col-xxl-3 col-lg-4 col-md-6">
                <div class="team-item text-center mb-30 d-block overflow-hidden wow fadeInUp">

                    <!-- PHOTO -->
                    <div class="media">
                        <img src="<?= base_url($p['photo'] ?: 'uploads/images/noimg.jpg') ?>"
                             class="img-fluid"
                             alt="<?= $p['title'] ?>">
                    </div>

                    <!-- NAME & DESIGNATION -->
                    <div class="text d-flex align-items-center justify-content-center">
                        <div class="left">
                            <h5 class="title color-white">
                                <?= $p['title'] ?>
                            </h5>
                            <span class="position color-white font-la fw-500">
                                <?= $p['designation'] ?>
                            </span>
                        </div>
                    </div>

                    <!-- SOCIAL ICONS -->
                    <div class="team-social mt-15">

                        <a href="#" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>

                        <a href="#" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>

                        <a href="#" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>

                        <a href="#" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>

                    </div>

                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center">
            <p>No presidents found.</p>
        </div>
    <?php endif; ?>

</div>


        <!-- <div class="row">
            <div class="col-12">
                <div class="team__content text-center mt-xs-35 mt-sm-40 mt-md-50 mt-lg-60 mt-80 wow fadeInUp" data-wow-delay=".3s">
                    <h6 class="title fw-500 color-black">
                        Learn More About Our Esteemed Presidents:
                        <a href="Presidents.html">
                            Explore History <i class="fas fa-book-open"></i>
                        </a>
                    </h6>
                </div>
            </div>
        </div> -->
    </div>
</section>
<!-- presidents-area end -->












    

