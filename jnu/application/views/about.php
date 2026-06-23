
  

    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">About Us</div>
                    <div class="page-title">
                        <h1>Know About <span>JNU Odisha</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            About Us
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



    <section class="about-background pt-80 pb-80">
    <div class="container">
        <div class="row align-items-center gy-4">
            
            <!-- LEFT CONTENT -->
            <div class="col-lg-6 col-md-12">
                <div class="section-content pe-lg-4">
                    <h2 class="section-title mb-20"><?= $data['title']?></h2>

                    <p class="mb-15">
                        <?= $data['description']?>
                    </p>

                    <p class="mb-0">
                       <?= $data['description1']?>
                    </p>
                </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-lg-6 col-md-12">
                <div class="about-background__image ps-lg-4 text-center">
                    <img src="<?= base_url('uploads/')?>images/pages/<?= $data['photo']?>" alt="JNU Campus" class="img-fluid rounded">
                </div>
            </div>

        </div>
    </div>
</section>












  <?php if (!empty($about)): ?>

<section class="our-company pb-xs-80 pb-100 pt-120 overflow-hidden">
    <div class="container">
        <div class="row">

            <!-- LEFT IMAGE + EXPERIENCE -->
            <div class="col-lg-3 col-sm-6">
                <div class="our-company__meida wow fadeInUp" data-wow-delay=".3s">

                    <img src="<?= base_url($about['photo']); ?>"
                         class="img-fluid" style="height:318px;" alt="About Image">

                    <div class="years-experience overflow-hidden bg-red mt-20 mt-sm-10 mt-xs-10 text-center">
                        <div class="number mb-5 color-white">
                            <span class="counter"><?= $about['exp_year']; ?></span><sup>+</sup>
                        </div>
                        <h5 class="title color-white">Years of Alumni Legacy</h5>
                    </div>

                </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-lg-3 col-sm-6">
                <div class="our-company__meida border-radius wow fadeInUp" data-wow-delay=".5s">

                    <img src="<?= base_url($about['photo1']); ?>"
                         class="img-fluid" style="height:500px;" alt="About Image">

                    <div class="horizental-bar bg-red"></div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="col-lg-6">
                <div class="our-company__content mt-md-50 mt-sm-40 mt-xs-35 wow fadeInUp" data-wow-delay=".7s">

                    <span class="sub-title fw-500 color-red text-uppercase mb-sm-10 mb-xs-5 mb-20 d-block">
                        <img src="<?= base_url('uploads/img/home/line.svg'); ?>" class="img-fluid mr-10" alt="">
                        <?= !empty($about['subtitle']) ? $about['subtitle'] : 'About the Association'; ?>
                    </span>

                    <h2 class="title color-pd_black mb-20 mb-sm-15 mb-xs-10">
                        <?= $about['title']; ?>
                    </h2>

                    <div class="descriiption font-la mb-30 mb-md-25 mb-sm-20 mb-xs-15">
                        <?= $about['description']; ?>
                    </div>

                    <div class="client-feedback d-flex flex-column flex-sm-row">

                        <!-- LIFE MEMBERS -->
                        <div class="client-feedback__item client-feedback__item-two text-center">
                            <div class="client-feedback__item-header">
                                <span class="color-red font-la fw-600 text-uppercase">Life Members</span>
                            </div>

                            <div class="client-feedback__item-body">
                                <div class="number mb-10 mb-xs-5 color-pd_black fw-600">
                                    <span class="counter"><?= $about['life_members_exp']; ?></span>+
                                </div>
                                <div class="description font-la mb-10 mb-xs-5">
                                    <p><?= $about['life_members_content']; ?></p>
                                </div>
                            </div>
                        </div>

                        <!-- ANNUAL MEMBERS -->
                        <div class="client-feedback__item client-feedback__item-two text-center">
                            <div class="client-feedback__item-header">
                                <span class="color-red font-la fw-600 text-uppercase">Annual Members</span>
                            </div>

                            <div class="client-feedback__item-body">
                                <div class="number mb-10 mb-xs-5 color-pd_black fw-600">
                                    <span class="counter"><?= $about['annual_members_exp']; ?></span>+
                                </div>
                                <div class="description font-la mb-10 mb-xs-5">
                                    <p><?= $about['annual_members_content']; ?></p>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?php endif; ?>
