
<style>
    /* Collaboration Cards */
.collab-card {
    background: #ffffff;
    padding: 32px;
    border-radius: 10px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
    height: 100%;
}

/* Accent border */
.accent-card {
    border-left: 5px solid #F34677;
}

/* Partner type boxes */
.partner-type-box {
    background: #f9f9f9;
    padding: 25px;
    text-align: center;
    border-radius: 8px;
    height: 100%;
    transition: all 0.3s ease;
}

.partner-type-box h6 {
    font-weight: 600;
    margin-bottom: 8px;
    color: #222;
}

.partner-type-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

/* CTA */
.collab-cta {
    background: #fff5f8;
    padding: 50px 30px;
    border-radius: 12px;
}

/* Arrow list (reuse) */
.arrow-list {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.arrow-list li {
    position: relative;
    padding-left: 24px;
    margin-bottom: 12px;
    font-size: 15px;
    line-height: 1.6;
}

.arrow-list li::before {
    content: "➤";
    position: absolute;
    left: 0;
    top: 0;
    color: #F34677;
    font-size: 14px;
}

</style>

    <!-- header end -->

    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text"> Partnerships</div>
                    <div class="page-title">
                        <h1>Collaborations  <span>& Partnerships</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Collaborations & Partnerships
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




<!-- collaborations-partnerships start -->
<section class="collaborations pt-120 pb-120 overflow-hidden">
    <div class="container">

        <!-- Page Header -->
        <div class="row mb-70">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                
                <h4 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
             <?= $data['title']?>
          </h4>
                <!-- <p class="font-la mt-10">
                    Building strong, ethical, and knowledge-driven partnerships
                    to advance research, policy, and social transformation.
                </p> -->
            </div>
        </div>

        <!-- Why Collaborate -->
        <div class="row mb-60">
            <div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".3s">
                <div class="collab-card accent-card">
                    <h4 class="mb-15">Why Collaborate with AAJO</h4>
                    <?= $data['description']; ?>
                </div>
            </div>

            <div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                <div class="collab-card accent-card">
                    <h4 class="mb-15">Our Collaboration Vision</h4>
                     <?= $data['description1']; ?>
                </div>
            </div>
        </div>

        <!-- Types of Partnerships -->
    

        <!-- What We Do Together -->
       

    </div>
</section>
<!-- collaborations-partnerships end -->












