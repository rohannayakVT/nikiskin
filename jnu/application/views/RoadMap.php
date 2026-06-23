
<style>
    /* Vision Box */
.vision-box {
    background: #f9f9f9;
    padding: 25px;
    border-radius: 8px;
    border-left: 5px solid #F34677;
}

.vision-box ul {
    padding-left: 0;
    list-style: none;
}

.vision-box li {
    margin-bottom: 10px;
    font-weight: 500;
}

/* Roadmap Cards */
.roadmap-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    height: 100%;
    border-left: 5px solid #F34677;
}

.roadmap-card ul {
    padding-left: 18px;
}

/* Focus Areas */
.focus-box {
    background: #F34677;
    color: #fff;
    text-align: center;
    padding: 20px;
    border-radius: 6px;
    font-weight: 600;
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


    <div class="header-gutter home"></div>
    <!-- header end -->

    <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Vision 2036</div>
                    <div class="page-title">
                        <h1>Vision  <span>2036</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Vision 2036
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




<!-- vision-2036 start -->
<section class="vision-2036 pt-120 pb-120 overflow-hidden">
    <div class="container">

        <!-- Page Header -->
        <div class="row mb-60">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                
                <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
            <?= $data['title']?>
          </h6>
                <!-- <p class="font-la mt-10">
                    A long-term vision to strengthen AAJO as a platform of academic excellence,
                    social justice, and collective leadership.
                </p> -->
            </div>
        </div>

        <!-- Vision -->
        <div class="row mb-60 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay=".3s">
                <h3 class="color-d_black mb-20"></h3>
                <!-- <p class="font-la">
                     <?= $data['description']?>
                </p> -->
                <p class="font-la">
                     <?= $data['description']?>
                </p>
            </div>
<!-- 
            <div class="col-lg-6 wow fadeInRight" data-wow-delay=".4s">
                <div class="vision-box">
                     <?= $data['description1']?>
                    <ul>
                        <li>✔ Promote inclusive and critical academic discourse</li>
                        <li>✔ Build strong alumni–student networks</li>
                        <li>✔ Support research, publications, and knowledge sharing</li>
                        <li>✔ Strengthen leadership rooted in constitutional values</li>
                        <li>✔ Engage with society through action and dialogue</li>
                    </ul>
                </div>
            </div> -->
        </div>

        <!-- Strategic Roadmap -->
        <div class="row mb-50">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                <h3 class="color-d_black"> <?= $data['description1']?></h3>
                <!-- <p class="font-la">
                    Our roadmap outlines phased growth and focused initiatives
                    towards achieving Vision 2036.
                </p> -->
            </div>
        </div>

       <!-- <div class="row">

    <div class="col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".3s">
        <div class="roadmap-card">
            <h5 class="mb-15">Phase I: Foundation (2024–2025)</h5>
            <ul class="arrow-list">
                <li>Organisational strengthening</li>
                <li>Digital presence & data systems</li>
                <li>Membership enrolment & verification</li>
                <li>Regular academic & cultural events</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".4s">
        <div class="roadmap-card">
            <h5 class="mb-15">Phase II: Consolidation (2026–2028)</h5>
            <ul class="arrow-list">
                <li>Research groups & study circles</li>
                <li>Internal publications & newsletters</li>
                <li>Alumni engagement programs</li>
                <li>Capacity-building workshops</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".5s">
        <div class="roadmap-card">
            <h5 class="mb-15">Phase III: Expansion (2029–2032)</h5>
            <ul class="arrow-list">
                <li>National seminars & conferences</li>
                <li>Inter-university collaborations</li>
                <li>Policy dialogue & public outreach</li>
                <li>Mentorship and leadership programs</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-30 wow fadeInUp" data-wow-delay=".6s">
        <div class="roadmap-card">
            <h5 class="mb-15">Phase IV: Impact & Legacy (2033–2036)</h5>
            <ul class="arrow-list">
                <li>Global academic partnerships</li>
                <li>Think-tank & policy contributions</li>
                <li>Institutional knowledge archives</li>
                <li>Sustainable legacy initiatives</li>
            </ul>
        </div>
    </div>

</div>
 -->


        <!-- Core Focus Areas -->
        <div class="row mt-60">
            <div class="col-12 wow fadeInUp" data-wow-delay=".3s">
                <h3 class="color-d_black mb-20 text-center">Core Focus Areas</h3>
            </div>

            <div class="col-md-6 col-lg-3 mb-30 wow fadeInUp" data-wow-delay=".3s">
                <div class="focus-box">Academic Excellence</div>
            </div>
            <div class="col-md-6 col-lg-3 mb-30 wow fadeInUp" data-wow-delay=".4s">
                <div class="focus-box">Social Justice & Inclusion</div>
            </div>
            <div class="col-md-6 col-lg-3 mb-30 wow fadeInUp" data-wow-delay=".5s">
                <div class="focus-box">Leadership Development</div>
            </div>
            <div class="col-md-6 col-lg-3 mb-30 wow fadeInUp" data-wow-delay=".6s">
                <div class="focus-box">Knowledge Dissemination</div>
            </div>
        </div>

    </div>
</section>
<!-- vision-2036 end -->













    