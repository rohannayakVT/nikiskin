
<style>
    /* Think Tank Cards */
.thinktank-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.06);
    height: 100%;
    border-left: 5px solid #F34677;
}

.thinktank-card h4 {
    font-weight: 600;
    color: #222;
}

/* Arrow bullet list */
.arrow-list {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.arrow-list li {
    position: relative;
    padding-left: 22px;
    margin-bottom: 10px;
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
                    <div class="transparent-text"> Think Tank</div>
                    <div class="page-title">
                        <h1>AAJO as  <span>a Think Tank</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                           AAJO as a Think Tank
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



<!-- aajo-think-tank start -->
<section class="aajo-think-tank pt-120 pb-120 overflow-hidden">
    <div class="container">

        <!-- Page Header -->
        <div class="row mb-60">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                
                 <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
             <?= $data['title']?>
          </h6>
                <!-- <p class="font-la mt-10">
                    Knowledge, policy, and social transformation rooted in constitutional values.
                </p> -->
            </div>
        </div>

        <div class="row">

            <!-- Container 1: Introduction -->
            <div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".3s">
                <div class="thinktank-card">
                    <h4 class="mb-15"><?= $data['description']?></h4>
                    <!-- <ul class="arrow-list">
                        <li>AAJO functions as an independent academic and policy-oriented think tank</li>
                        <li>Rooted in Ambedkarite thought, constitutionalism, and social justice</li>
                        <li>Anchored in the intellectual ecosystem of Jawaharlal Nehru University</li>
                        <li>Driven by scholars, researchers, students, and alumni</li>
                        <li>Committed to evidence-based analysis and critical inquiry</li>
                    </ul> -->
                </div>
            </div>

            <!-- Container 2: Vision -->
            <div class="col-lg-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
                <div class="thinktank-card">
                    <h4 class="mb-15"><?= $data['description1']?></h4>
                    
                </div>
            </div>

          
        </div>

    </div>
</section>
<!-- aajo-think-tank end -->












