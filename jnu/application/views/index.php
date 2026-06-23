
 <style>
     /* Horizontal scroll container */
.testimonial-scroll {
    display: flex;
    gap: 30px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding-bottom: 15px;
}

/* Hide scrollbar (optional – remove if you want visible bar) */
.testimonial-scroll::-webkit-scrollbar {
    height: 8px;
}
.testimonial-scroll::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}

/* Each card: 3 visible per row */
.testimonial-scroll-item {
    flex: 0 0 calc(33.333% - 20px);
    max-width: calc(33.333% - 20px);
}
.testimonial-scroll {
    display: flex;
    gap: 30px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding-bottom: 15px;
}

/* hide scrollbar (optional) */
.testimonial-scroll::-webkit-scrollbar {
    height: 0;
}

/* Tablet: 2 cards */
@media (max-width: 991px) {
    .testimonial-scroll-item {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

/* Mobile: 1 card */
@media (max-width: 575px) {
    .testimonial-scroll-item {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

 </style>
 <!--team-->
 <style>
     /* Horizontal scroll wrapper */
.team-scroll {
    display: flex;
    gap: 30px;
    overflow: hidden;
    scroll-behavior: smooth;
}

/* 4 cards visible */
.team-scroll-item {
    flex: 0 0 calc(25% - 22.5px);
    max-width: calc(25% - 22.5px);
}

/* Tablet */
@media (max-width: 991px) {
    .team-scroll-item {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

/* Mobile */
@media (max-width: 575px) {
    .team-scroll-item {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

 </style>
 <!--latest events-->
 <style>
     .blog-scroll {
    display: flex;
    gap: 30px;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    padding-bottom: 10px;
}

.blog-scroll-item {
    flex: 0 0 calc(33.333% - 20px);
    max-width: calc(33.333% - 20px);
}

/* Hide scrollbar */
.blog-scroll::-webkit-scrollbar {
    height: 0;
}

/* Tablet */
@media (max-width: 991px) {
    .blog-scroll-item {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

/* Mobile */
@media (max-width: 575px) {
    .blog-scroll-item {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

 </style>
<style>

/* =========================
   MOBILE RESPONSIVE BANNER
========================= */
@media only screen and (max-width: 767px){

.banner-home{
    padding-top: 60px !important;
    text-align: center !important;
    background-image: none !important; /* remove dotted background */
}
.banner-home:before{
    display: none;
}

.banner-home .banner-home__content{
    padding-bottom: 30px !important;
}

.banner-home .sub-title{
    font-size: 14px !important;
    margin-bottom: 10px !important;
}

.banner-home .title{
    font-size: 26px !important;
    line-height: 1.3 !important;
}

.banner-home .description p{
    font-size: 14px !important;
    line-height: 1.6 !important;
}

/* buttons mobile alignment */
.banner-home .theme-btn__wrapper{
    justify-content: center !important;
    gap: 10px !important;
}

.banner-home .theme-btn{
    font-size: 14px !important;
    padding: 10px 18px !important;
}

/* banner image */
.banner-home__media{
    text-align: center !important;
    margin-top: 20px !important;
}

.banner-home__media img{
    height: auto !important;
    max-height: 320px !important;
    width: 100% !important;
}

/* hide decorative svg */
.banner-home__media img.start{
    display: none !important;
}

}

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- banner-home start -->
    <section class="banner-home overflow-hidden pt-lg-100 pt-md-90 pt-sm-80 pt-xs-70">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="banner-home__content pb-lg-60 pb-md-50 pb-sm-45 pb-xs-40 wow fadeInLeft" data-wow-delay=".5s">
                    
                    <h6 class="sub-title color-white mb-20 mb-sm-15 mb-xs-10 d-inline-block">
                        Welcome To <span>Alumni Association</span>
                    </h6>

                    <h1 class="title color-white fw-bold mb-20 mb-sm-15 mb-xs-10">
                        Alumni Association of JNU, Odisha
                    </h1>

                    <div class="description font-la color-white mb-45 mb-md-30 mb-sm-25 mb-xs-20">
                        <p>
                            The Alumni Association of Jawaharlal Nehru University, Odisha connects
                            former students, fosters lifelong relationships, and strengthens the
                            bond between alumni and the university community.
                        </p>
                    </div>

                    <div class="theme-btn__wrapper d-flex flex-wrap">
                        <a href="<?= base_url('home/')?>about" class="theme-btn fw-600 btn-red">
                            About Us <i class="fas fa-angle-double-right"></i>

</i>
                        </a>
                        <a href="<?= base_url('home/')?>Contact" class="theme-btn fw-600 btn-white-border">
                            Contact Us <i class="fas fa-angle-double-right"></i>

</i>
                        </a>
                    </div>

                </div>
            </div>

            <div class="col-xl-6">
               <div class="banner-home__media">
    <img src="<?= base_url('uploads/img/banner/banner-start.svg') ?>" class="img-fluid start" alt="">
    <img src="<?= base_url('uploads/images/JNU1.png') ?>" class="img-fluid" alt="" style="height: 680px;">
</div>

            </div>
        </div>
    </div>
</section>


    <!-- banner-home end -->
    

    <div class="our-company-financial overflow-hidden">
    <div class="overly">
        <div class="container"></div>
    </div>

    <!-- financial-area start -->
    <section class="financial pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
        <div class="container">
            <div class="row mb-minus-30">

                <div class="col-xl-4 col-md-6">
                    <div class="financial__item d-flex mb-30 wow fadeInUp" data-wow-delay=".3s"
                        style="background-image: url(assets/img/home/financial__item-bg.png)">
                        <div class="icon">
                            <img src="<?= base_url('uploads/')?>/img/icon/growth.svg" alt="">
                        </div>

                        <div class="text">
                            <h6 class="title color-pd_black mb-10 mb-xs-5">Strong Alumni Network</h6>

                            <div class="description font-la">
                                <p>
                                    Connecting alumni across generations to build a strong, engaged,
                                    and supportive JNU community.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="financial__item d-flex mb-30 wow fadeInUp" data-wow-delay=".5s"
                        style="background-image: url(assets/img/home/financial__item-bg.png)">
                        <div class="icon">
                            <img src="<?= base_url('uploads/')?>/img/icon/planning-1.svg" alt="">
                        </div>

                        <div class="text">
                            <h6 class="title color-pd_black mb-10 mb-xs-5">Engagement & Activities</h6>

                            <div class="description font-la">
                                <p>
                                    Organizing reunions, academic interactions, cultural events,
                                    and alumni-led initiatives.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="financial__item d-flex mb-30 wow fadeInUp" data-wow-delay=".7s"
                        style="background-image: url(assets/img/home/financial__item-bg.png)">
                        <div class="icon">
                            <img src="<?= base_url('uploads/')?>/img/icon/international.svg" alt="">
                        </div>

                        <div class="text">
                            <h6 class="title color-pd_black mb-10 mb-xs-5">Global Outreach</h6>

                            <div class="description font-la">
                                <p>
                                    Strengthening global connections among JNU alumni to support
                                    collaboration and mentorship worldwide.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- financial-area end -->

    <!-- our-company start -->
<?php if (!empty($about)) : ?>

<section class="our-company pb-xs-80 pb-100 pt-120 overflow-hidden">
<div class="container">
<div class="row">

<!-- LEFT IMAGE -->
<div class="col-lg-3 col-sm-6">
<div class="our-company__meida wow fadeInUp" data-wow-delay=".3s">

<img src="<?= base_url(!empty($about['photo']) ? $about['photo'] : 'uploads/images/noimg.jpg'); ?>"
     class="img-fluid" style="height:318px;" alt="About Image">

<div class="years-experience overflow-hidden bg-red mt-20 text-center">
<div class="number mb-5 color-white">
<span class="counter"><?= $about['exp_year'] ?? '0'; ?></span><sup>+</sup>
</div>
<h5 class="title color-white">Years of Alumni Legacy</h5>
</div>

</div>
</div>

<!-- RIGHT IMAGE -->
<div class="col-lg-3 col-sm-6">
<div class="our-company__meida border-radius wow fadeInUp" data-wow-delay=".5s">

<img src="<?= base_url(!empty($about['photo1']) ? $about['photo1'] : 'uploads/images/noimg.jpg'); ?>"
     class="img-fluid" style="height:500px;" alt="About Image">

<div class="horizental-bar bg-red"></div>
</div>
</div>

<!-- CONTENT -->
<div class="col-lg-6">
<div class="our-company__content wow fadeInUp" data-wow-delay=".7s">

<span class="sub-title fw-500 color-red text-uppercase mb-20 d-block">
<img src="<?= base_url('uploads/img/home/line.svg'); ?>" class="img-fluid mr-10" alt="">
<?= $about['subtitle'] ?? 'About the Association'; ?>
</span>

<h2 class="title color-pd_black mb-20">
<?= $about['title'] ?? ''; ?>
</h2>

<div class="descriiption font-la mb-30">
<?= $about['description'] ?? ''; ?>
</div>

<div class="client-feedback d-flex flex-column flex-sm-row">

<!-- LIFE -->
<div class="client-feedback__item text-center">
<span class="color-red fw-600 text-uppercase">Life Members</span>
<div class="number fw-600">
<span class="counter"><?= $about['life_members_exp'] ?? '0'; ?></span>+
</div>
<p><?= $about['life_members_content'] ?? ''; ?></p>
</div>

<!-- ANNUAL -->
<div class="client-feedback__item text-center">
<span class="color-red fw-600 text-uppercase">Annual Members</span>
<div class="number fw-600">
<span class="counter"><?= $about['annual_members_exp'] ?? '0'; ?></span>+
</div>
<p><?= $about['annual_members_content'] ?? ''; ?></p>
</div>

</div>
</div>
</div>

</div>
</div>
</section>

<?php endif; ?>

    <!-- our-company end -->
</div>


    <!-- planning-success start -->
    <section class="planning-success pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-130 overflow-hidden" style="background-image: url('<?= base_url('uploads/images/bg.jpg') ?>')">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-9">
                <div class="planning-success__content mb-xs-35 wow fadeInUp" data-wow-delay=".3s">
                    <h2 class="title mb-20 mb-sm-15 mb-xs-10 color-white">
                        Strong Alumni Connections Build a Stronger Future
                    </h2>

                    <div class="description font-la color-white mb-40 mb-sm-30 mb-xs-20">
                        <p>
                            The Alumni Association of JNU, Odisha fosters lifelong relationships among
                            alumni, encourages collaboration, and supports the academic and social
                            growth of the university through shared experiences and collective efforts.
                        </p>
                    </div>
<br>
                    <a href="<?= base_url('home/')?>about" class="theme-btn btn-sm btn-red">
                        About Us <i class="fas fa-angle-double-right"></i>

</i>
                    </a>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="planning-success__video wow fadeInUp" data-wow-delay=".5s">
                    <a href="#"
                       class="popup-video mx-auto"
                       data-effect="mfp-move-from-top">
                        <i class="fas fa-play" style="font-size: 15px; color: #fff;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- planning-success end -->

    <!-- why-choose start -->
    <section class="why-choose why-choose__home pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="why-choose__content why-choose__content-home wow fadeInUp" data-wow-delay=".3s">
                    <div class="why-choose__text">
                       <span class="sub-title d-block fw-500 color-red text-uppercase mb-sm-10 mb-xs-5 mb-15">
    <img src="<?= base_url('uploads/img/home/line.svg') ?>" class="img-fluid mr-10" alt=""> Alumni Association
</span>

                        <h2 class="title color-pd_black">Connecting Alumni for a Shared Future</h2>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="why-choose__content why-choose__content-home mt-md-25 mt-sm-20 mt-xs-20 wow fadeInUp" data-wow-delay=".5s">
                    <div class="description font-la">
                        <p>
                            The Alumni Association of JNU, Odisha strengthens lifelong bonds among alumni,
                            encourages collaboration, and supports academic, social, and developmental
                            initiatives of the university.
                        </p>
                    </div>

                    <a href="<?= base_url('home/')?>Contact" class="theme-btn btn-sm btn-red mt-30 mt-sm-25 mt-xs-20">
                        Contact Us <i class="fas fa-angle-double-right"></i>

</i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="why-choose__item-wrapper why-choose__item-two-wrapper d-grid justify-content-between mt-60 mt-md-50 mt-sm-40 mt-xs-30 wow fadeInUp" data-wow-delay=".7s">

                    <div class="why-choose__item why-choose__item-two" style="background-image: url(assets/img/home/why-choose__item-two-overly.png);">
                        <div class="icon mb-30 mb-lg-20 mb-md-10 mb-xs-5 color-red">
                            <i class="fas fa-user-tie"></i>
                        </div>

                        <h6 class="title color-pd_black fw-600 mb-15 mb-xs-10">Lifelong Alumni Network</h6>

                        <div class="description font-la mb-20 mb-sm-15 mb-xs-10">
                            <p style="text-align: justify;">
                                Building strong and lasting connections among alumni across generations
                                and professional fields.
                            </p>
                        </div>

                        <!-- <a href="#" class="color-red d-block">
                            Read More <i class="fas fa-angle-double-right"></i>

</i>
                        </a> -->
                    </div>

                    <div class="why-choose__item why-choose__item-two" style="background-image: url(assets/img/home/why-choose__item-two-overly.png);">
                        <div class="icon mb-30 mb-lg-20 mb-md-10 mb-xs-5 color-red">
                            <i class="fa fa-angle-double-right"></i>

                        </div>

                        <h6 class="title color-pd_black fw-600 mb-15 mb-xs-10">Leadership & Governance</h6>

                        <div class="description font-la mb-20 mb-sm-15 mb-xs-10">
                            <p style="text-align: justify;">
                                Guided by an executive body and members committed to transparency,
                                integrity, and collective progress.
                            </p>
                        </div>

                        <!-- <a href="#" class="color-red d-block">
                            Read More <i class="fas fa-angle-double-right"></i>

</i>
                        </a> -->
                    </div>

                    <div class="why-choose__item why-choose__item-two" style="background-image: url(assets/img/home/why-choose__item-two-overly.png);">
                        <div class="icon mb-30 mb-lg-20 mb-md-10 mb-xs-5 color-red">
                              <i class="fa fa-graduation-cap"></i>
                        </div>

                        <h6 class="title color-pd_black fw-600 mb-15 mb-xs-10">Alumni Engagement Activities</h6>

                        <div class="description font-la mb-20 mb-sm-15 mb-xs-10">
                            <p style="text-align: justify;">
                                Organizing reunions, academic discussions, mentorship programs,
                                and cultural events for alumni participation.
                            </p>
                        </div>

                        <!-- <a href="#" class="color-red d-block">
                            Read More <i class="fas fa-angle-double-right"></i>

</i>
                        </a> -->
                    </div>

                    <div class="why-choose__item why-choose__item-two" style="background-image: url(assets/img/home/why-choose__item-two-overly.png);">
                        <div class="icon mb-30 mb-lg-20 mb-md-10 mb-xs-5 color-red">
                            <i class="fa fa-handshake-o"></i>

                        </div>

                        <h6 class="title -pd_black secondary-500 6b-15 mb-xs-10">Mentorship & Support</h6>

                        <div class="description font-la mb-20 mb-sm-15 mb-xs-10">
                            <p>
                                Supporting students and young alumni through guidance, mentorship,
                                and professional development initiatives.
                            </p>
                        </div>

                        <!-- <a href="#" class="color-red d-block">
                            Read More <i class="fas fa-angle-double-right"></i>

</i>
                        </a> -->
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


    <!-- why-choose end -->

    <!-- get-free end -->
    <!-- <section class="get-free get-free-home overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="get-free__content-wrapper overflow-hidden" style="background-image: url(assets/img/services/get-free-bg.png);">
                        <div class="get-free__content d-flex align-items-center justify-content-between">
                            <div class="get-free__content-text wow fadeInUp" data-wow-delay=".3s">
                                <h2 class="title mb-10 mb-xs-5 color-white">Get Free Quote</h2>

                                <div class="description color-white font-la fw-500">
                                    Perfect solution for your Company
                                </div>
                            </div>

                            <div class="get-free__content-form wow fadeInUp" data-wow-delay=".3s">
                                <form class="d-flex flex-column flex-lg-row">
                                    <div class="single-personal-info">
                                        <input type="text" placeholder="Your Name">
                                    </div>
                                    <div class="single-personal-info">
                                        <input type="email" placeholder="Your e-mail">
                                    </div>

                                    <button type="submit" class="theme-btn btn-sm">Get Quote <i class="fas fa-angle-double-right"></i>

</i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- get-free end -->

    <!-- work-process end -->
    <section class="work-process work-process-home bg-dark_red pb-xs-80 pb-sm-100 pb-md-100 pb-120 overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="pricing__content mb-60 mb-sm-40 mb-xs-30 text-center wow fadeInUp" data-wow-delay=".3s">
                    <span class="sub-title d-block fw-500 color-red text-uppercase mb-sm-10 mb-xs-5 mb-15">
                        <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt=""> Alumni Journey
                    </span>
                    <h2 class="title color-pd_black">How the Alumni Association Works</h2>
                </div>
            </div>
        </div>

        <div class="row mb-minus-30 last_no_bullet">
            
            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center wow fadeInUp" data-wow-delay=".3s">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                             <i class="fa fa-user-plus"></i>
                        </div>

                        <button class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly-1.png)">
                            Step - 1
                        </button>
                    </div>

                    <div class="text">
                        <h6 class="title color-pd_black mb-15 mb-sm-10 mb-xs-5">Join the Association</h6>

                        <div class="description font-la">
                            <p>
                                Alumni register as life or annual members to become part of the JNU
                                alumni community.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center wow fadeInUp" data-wow-delay=".5s">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                          <i class="fas fa-network-wired"></i>

                        </div>

                        <button class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly-1.png)">
                            Step - 2
                        </button>
                    </div>

                    <div class="text">
                        <h6 class="title color-pd_black mb-15 mb-sm-10 mb-xs-5">Connect & Network</h6>

                        <div class="description font-la">
                            <p>
                                Members connect with fellow alumni through meetings, events, and
                                digital platforms.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center wow fadeInUp" data-wow-delay=".7s">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                           <i class="fas fa-hand-holding-heart"></i>

                        </div>

                        <button class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly-1.png)">
                            Step - 3
                        </button>
                    </div>

                    <div class="text">
                        <h6 class="title color-pd_black mb-15 mb-sm-10 mb-xs-5">Engage & Contribute</h6>

                        <div class="description font-la">
                            <p>
                                Alumni participate in mentorship, academic interactions, and
                                community initiatives.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-sm-6">
                <div class="work-process__item work-process__item-two mb-30 text-center wow fadeInUp" data-wow-delay=".9s">
                    <div class="icon-wrapper d-flex">
                        <div class="icon">
                           <i class="fas fa-seedling"></i>

                        </div>

                        <button class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly-1.png)">
                            Step - 4
                        </button>
                    </div>

                    <div class="text">
                        <h6 class="title color-pd_black mb-15 mb-sm-10 mb-xs-5">Give Back & Grow</h6>

                        <div class="description font-la">
                            <p>
                                Alumni support the university and fellow students, helping strengthen
                                JNU’s legacy and future.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


    <!-- work-process end -->

    <!-- our-portfolio-home start -->
    <section class="our-portfolio-home pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="our-portfolio-home__content text-center mb-60 mb-sm-50 mb-xs-40 wow fadeInUp" data-wow-delay=".3s">
                    <span class="sub-title fw-500 text-uppercase mb-sm-10 mb-xs-5 mb-15 d-block color-red">
                        <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt=""> Alumni Highlights
                    </span>
                    <h2 class="title color-pd_black">Alumni Activities & Engagements</h2>
                </div>
            </div>
        </div>

        <div class="row mb-minus-30">
            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30 wow fadeInUp" data-wow-delay=".3s">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="<?= base_url('uploads/')?>images/img1.jpg" class="img-fluid" alt="" style="height: 325px;">
                        </div>
                    </div>

                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="#">Alumni, Networking</a>
                            </div>

                            <h5 class="color-pd_black mb-15 mb-xs-10">
                                <a href="#">Alumni Meets & Reunions Events</a>
                            </h5>
                            <div class="description font-la">
                                <p>
                                    Regular alumni reunions and meets that reconnect graduates and
                                    strengthen lifelong relationships.
                                </p>
                            </div>
                        </div>

                        <div class="btn-link-share">
                            <a href="<?= base_url('home/')?>about" class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly.png)">
                                View Details <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30 wow fadeInUp" data-wow-delay=".5s">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="<?= base_url('uploads/')?>images/img2.jpg" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="#">Mentorship, Careers</a>
                            </div>

                            <h5 class="color-pd_black mb-15 mb-xs-10">
                                <a href="#">Mentorship & Career Guidance</a>
                            </h5>
                            <div class="description font-la">
                                <p>
                                    Alumni mentoring students and young graduates through career
                                    guidance and professional insights.
                                </p>
                            </div>
                        </div>

                        <div class="btn-link-share">
                            <a href="<?= base_url('home/')?>about" class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly.png)">
                                View Details <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 col-12">
                <div class="our-portfolio-home__item mb-30 wow fadeInUp" data-wow-delay=".7s">
                    <div class="featured-thumb">
                        <div class="media overflow-hidden">
                            <img src="<?= base_url('uploads/')?>images/img3.jpg" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="content d-flex flex-row">
                        <div class="left">
                            <div class="post-author mb-5 mb-xs-5 text-uppercase">
                                <a href="#">Community, Outreach</a>
                            </div>

                            <h5 class="color-pd_black mb-15 mb-xs-10">
                                <a href="#">Community & Social Initiatives</a>
                            </h5>
                            <div class="description font-la">
                                <p>
                                    Alumni-led social, academic, and community outreach initiatives
                                    supporting students and society.
                                </p>
                            </div>
                        </div>

                        <div class="btn-link-share">
                            <a href="<?= base_url('home/')?>about" class="theme-btn color-pd_black" style="background-image: url(assets/img/home/theme-btn-overly.png)">
                                View Details <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<!--        <div class="row">-->
<!--            <div class="col-12">-->
<!--                <div class="our-portfolio-home__read-more text-center mt-50 mt-md-40 mt-sm-35 mt-xs-30 wow fadeInUp" data-wow-delay=".3s">-->
<!--                    <a href="#" class="theme-btn btn-border">-->
<!--                        View All Alumni Activities <i class="fas fa-angle-double-right"></i>-->

<!--</i>-->
<!--                    </a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
    </div>
</section>


    <!-- our-portfolio-home end -->

    <!-- our-team-home-1 start -->
    <section class="our-team our-team-home-1 bg-dark_red pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="our-team__content mb-60 text-center wow fadeInUp" data-wow-delay=".3s">
                    <span class="sub-title fw-500 color-red text-uppercase mb-15 d-block">
                        <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt=""> Our Faculty
                    </span>
                    <h2 class="title color-d_black">Dedicated Academic Team</h2>
                </div>
            </div>
        </div>

        <!-- SCROLL CONTAINER -->
        <div class="team-scroll">

            <?php if (!empty($teams)): ?>
                <?php foreach ($teams as $team): ?>

                    <div class="team-scroll-item wow fadeInUp">
                        <div class="team-item team-item-three text-center d-block overflow-hidden">

                            <div class="media">
                                <img src="<?= base_url($team->photo ?: 'uploads/images/team/noimg.jpg') ?>"
                                     class="img-fluid" alt="<?= $team->name ?>">
                            </div>

                            <div class="text d-flex align-items-center justify-content-center">
                                <div class="left">
                                    <h5 class="title color-white"><?= $team->name ?></h5>
                                    <span class="position color-white font-la fw-500">
                                        <?= $team->designation ?>
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>
</section>


    <!-- our-team-home-1 end -->

    <!-- testimonial start -->
    
<section class="testimonial test pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-sm-9">
                <div class="employee-friendly__content wow fadeInUp" data-wow-delay=".3s">
                    <span class="sub-title fw-500 color-red text-uppercase mb-15 d-block">
                        <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt=""> testimonials
                    </span>
                    <h2 class="title color-pd_black">What Students Say About Us</h2>
                </div>
            </div>
        </div>

        <!-- Horizontal Scroll Wrapper -->
        <div class="testimonial-scroll mt-65">

            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $t): ?>

                    <div class="testimonial-scroll-item wow fadeInUp">
                        <div class="testimonial__item testimonial-item-three h-100">

                            <div class="testimonial__item-header d-flex justify-content-between align-items-center mb-25">
                                <div class="left d-flex align-items-center">

                                    <div class="media overflow-hidden">
                                        <img src="<?= base_url($t->photo ?: 'uploads/images/testimonial/noimg.jpg') ?>"
                                             class="img-fluid"
                                             alt="<?= $t->name ?>">
                                    </div>

                                    <div class="meta ms-2">
                                        <div class="rating color-yellow">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fa fa-star <?= ($i <= $t->rating) ? '' : 'text-muted' ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="right">
                                    <i class="fa fa-quote-right"></i>
                                </div>
                            </div>

                            <div class="description mb-25">
                                <p><?= nl2br($t->description); ?></p>
                            </div>

                            <div class="testimonial__item-footer">
                                <span class="name">
                                    <?= $t->name ?>
                                    <span>- <?= $t->designation ?></span>
                                </span>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>
</section>




    <!-- testimonial end -->

    <div class="can-help-overly-home overflow-hidden">
    <div class="can-help-overly">
        <div class="container"></div>
    </div>

    <!-- can-help start -->
    <!-- <section class="can-help can-help-home-1 pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-120 overflow-hidden">
        <div class="can-help-background" style="background-image: url(assets/img/home/can-help-background.png)"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-7">
                    <div class="can-help__content mb-sm-40 mb-xs-40 mb-md-45 mb-lg-50 wow fadeInUp" data-wow-delay=".3s">
                        <h2 class="title color-white mb-sm-15 mb-xs-10 mb-20">
                            Shape Your Future With Quality Education
                        </h2>

                        <div class="description font-la mb-md-25 mb-sm-25 mb-xs-20 mb-lg-30 mb-40 color-white">
                            <p>
                                Jawaharlal Nehru University Odisha is dedicated to academic excellence,
                                research, and holistic student development in a supportive learning environment.
                            </p>
                        </div>

                        <div class="can-help__content-btn-group d-flex flex-column flex-sm-row">
                            <a href="tel:+1235568824" class="theme-btn d-flex flex-column flex-md-row align-items-md-center">
                                <div class="icon color-red">
                                    <i class="icon-call"></i>
                                </div>
                                <div class="text">
                                    <span class="font-la mb-10 d-block fw-500 color-white">Admission Helpline</span>
                                    <h5 class="fw-500 color-white">+123 556 8824</h5>
                                </div>
                            </a>

                            <a href="mailto:consulter@gmail.com" class="theme-btn d-flex flex-column flex-md-row align-items-md-center">
                                <div class="icon color-red">
                                    <i class="icon-email-1"></i>
                                </div>
                                <div class="text">
                                    <span class="font-la mb-10 d-block fw-500 color-white">Email Us</span>
                                    <h5 class="fw-500 color-white">info@jnuodisha.ac.in</h5>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="contact-form pt-md-30 pt-sm-25 pt-xs-20 pb-md-40 pb-sm-35 pb-xs-30 pt-xl-30 pb-xl-50 pt-45 pr-xl-50 pl-md-40 pl-sm-30 pl-xs-25 pr-md-40 pr-sm-30 pr-xs-25 pl-xl-50 pr-85 pb-60 pl-85 wow fadeInUp" data-wow-delay=".5s">
                        <div class="contact-form__header mb-sm-35 mb-xs-30 mb-40">
                            <h6 class="sub-title fw-500 color-red text-uppercase mb-15">
                                <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt=""> Get In Touch
                            </h6>
                            <h3 class="title color-d_black">Admission Enquiry</h3>
                        </div>

                        <form>
                            <div class="single-personal-info">
                                <input type="text" placeholder="Your Name">
                            </div>
                            <div class="single-personal-info">
                                <input type="email" placeholder="Your Email">
                            </div>
                            <div class="single-personal-info">
                                <input type="text" placeholder="Course Interested">
                            </div>
                            <div class="single-personal-info">
                                <textarea placeholder="Your Message"></textarea>
                            </div>

                            <button type="submit" class="theme-btn btn-sm btn-red">
                                Submit Enquiry <i class="fas fa-angle-double-right"></i>

</i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- can-help end -->

    <!-- blog-news start -->
  <section class="blog-news pb-xs-80 pb-sm-100 pb-md-100 pb-120 pt-120">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-12">
                <div class="blog-news__content text-center wow fadeInUp" data-wow-delay=".3s">
                    <span class="sub-title fw-500 text-uppercase mb-15 d-block color-red">
                        <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
                        News & Updates
                    </span>
                    <h2 class="title color-d_black">Latest Announcements & Events</h2>
                </div>
            </div>
        </div>

        <!-- SCROLL CONTAINER -->
        <div class="blog-scroll mt-60">

            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>

                    <?php
                        $date  = strtotime($event->event_date);
                        $day   = date('d', $date);
                        $month = date('M', $date);
                        $year  = date('Y', $date);
                    ?>

                    <div class="blog-scroll-item">
                        <div class="blog-item blog-item-three">

                            <div class="blog-featured-thumb mb-50">
                                <div class="media overflow-hidden">
                                    <img src="<?= base_url($event->photo ?: 'uploads/noimg.jpg') ?>"
                                         class="img-fluid"
                                         alt="<?= $event->title ?>">
                                </div>

                                <div class="date">
                                    <span><?= $day ?></span>
                                    <span><?= $month ?></span>
                                    <span><?= $year ?></span>
                                </div>
                            </div>

                            <div class="content pr-30 pb-30 pl-30">
                                <div class="post-author mb-5">
                                    <a href="#">Events</a>
                                </div>

                                <h4><a href="#"><?= $event->title ?></a></h4>
                                <p><?= $event->subtitle ?></p>

                                <div class="btn-link-share mt-15">
                                    <a href="<?= base_url('home/') ?>Gallery"
                                       class="theme-btn btn-red btn-md fw-600">
                                        Read More <i class="fas fa-angle-double-right"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center">No events found.</p>
            <?php endif; ?>

        </div>

    </div>
</section>


    <!-- blog-news end -->
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
$(document).ready(function () {
    if ($('.testimonial-slider').length) {
        $('.testimonial-slider').owlCarousel({
            loop: true,
            margin: 20,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 3000,
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                1200: { items: 3 } // 3 items per slide
            }
        });
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const slider = document.querySelector(".testimonial-scroll");
    const cards  = document.querySelectorAll(".testimonial-scroll-item");

    if (!slider || cards.length === 0) return;

    const cardWidth = cards[0].offsetWidth + 30; // card width + gap
    let index = 0;
    let interval;
    let isHovered = false;

    function autoSlide() {
        if (isHovered) return;

        index++;

        // last possible slide index
        const maxIndex = cards.length - 3;

        if (index > maxIndex) {
            index = 0;
        }

        slider.scrollTo({
            left: index * cardWidth,
            behavior: "smooth"
        });
    }

    interval = setInterval(autoSlide, 2500); // slide delay

    // Pause on hover
    slider.addEventListener("mouseenter", () => isHovered = true);
    slider.addEventListener("mouseleave", () => isHovered = false);

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const slider = document.querySelector(".team-scroll");
    const items  = document.querySelectorAll(".team-scroll-item");

    if (!slider || items.length < 5) return;

    const gap = 30;
    const visibleItems = 4;
    const itemWidth = items[0].offsetWidth + gap;
    let index = 0;
    let isHovered = false;

    /* Clone first 4 items for infinite loop */
    for (let i = 0; i < visibleItems; i++) {
        slider.appendChild(items[i].cloneNode(true));
    }

    function slideNext() {
        if (isHovered) return;

        index++;
        slider.scrollTo({
            left: index * itemWidth,
            behavior: "smooth"
        });

        if (index === items.length) {
            setTimeout(() => {
                slider.scrollLeft = 0;
                index = 0;
            }, 600);
        }
    }

    setInterval(slideNext, 2500);

    slider.addEventListener("mouseenter", () => isHovered = true);
    slider.addEventListener("mouseleave", () => isHovered = false);

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const slider = document.querySelector(".blog-scroll");
    if (!slider) return;

    let items = slider.querySelectorAll(".blog-scroll-item");
    const visibleItems = 3;

    if (items.length <= visibleItems) return;

    const gap = 30;
    const itemWidth = items[0].offsetWidth + gap;
    let index = 0;
    let isHovered = false;

    // clone items for infinite scroll
    items.forEach(item => slider.appendChild(item.cloneNode(true)));

    items = slider.querySelectorAll(".blog-scroll-item");
    const resetPoint = items.length / 2;

    function slideNext() {
        if (isHovered) return;

        index++;
        slider.scrollTo({
            left: index * itemWidth,
            behavior: "smooth"
        });

        if (index >= resetPoint) {
            setTimeout(() => {
                slider.scrollLeft = 0;
                index = 0;
            }, 600);
        }
    }

    setInterval(slideNext, 2500);

    slider.addEventListener("mouseenter", () => isHovered = true);
    slider.addEventListener("mouseleave", () => isHovered = false);

});
</script>





   