 
<style>
    /* Vikashita Odisha Cards */
.odisha-card {
    background: rgba(255, 255, 255, 0.96);
    padding: 32px;
    border-radius: 10px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
    height: 100%;
    border-left: 5px solid #F34677;
}

/* Accent left border (policy feel) */
.accent-card {
    border-left: 5px solid #F34677;
}

/* Pillar boxes */
.pillar-box {
    background: #f9f9f9;
    padding: 25px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.pillar-box span {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: #F34677;
    margin-bottom: 8px;
}

.pillar-box h6 {
    font-weight: 600;
    color: #222;
}

.pillar-box:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

/* Arrow bullet list (reuse everywhere) */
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

/* Mobile */
@media (max-width: 767px) {
    .odisha-card {
        padding: 24px;
    }
}
.counter-area {
    margin-bottom: 80px; /* adjust as needed */
}


</style>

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
                    <div class="transparent-text">Vikashita Odisha Initiative</div>
                    <div class="page-title">
                        <h1>Vikashita Odisha  <span>Initiative</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Vikashita Odisha Initiative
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




<!-- vikashita-odisha start -->
<section class="vikashita-odisha pt-120 pb-120 overflow-hidden">
    <div class="container">

        <!-- Section Header -->
        <div class="row mb-70">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
               
                <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
             <?= $data['title']?>
          </h6>
                <p class="font-la mt-10">
                    A strategic vision to advance Odisha through inclusive growth,
                    knowledge-driven policy, and social justice.
                </p>
            </div>
        </div>

        <div class="row">

          <!-- Vision Card -->
<div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".3s">
    <div class="odisha-card accent-card">
        <h4 class="mb-15">Vision</h4>
        <?= $data['description']; ?>
    </div>
</div>

<!-- Objectives Card -->
<div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
    <div class="odisha-card accent-card">
        <h4 class="mb-15">Key Objectives</h4>
        <?= $data['description1']; ?>
    </div>
</div>


        </div>

    </div>
</section>
<!-- vikashita-odisha end -->












