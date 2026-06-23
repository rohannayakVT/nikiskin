   
<style>
    .achievement-box {
  background: #fff;
  padding: 35px 30px;
  border-radius: 14px;
  text-align: center;
  box-shadow: 0 10px 35px rgba(0,0,0,0.06);
  transition: all 0.35s ease;
  height: 100%;
}

.achievement-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 45px rgba(0,0,0,0.1);
}

.achievement-box .icon {
  width: 389px;
  height: 176px;
  background: #f5f5f5;   /* or remove if you want transparent */
  border-radius: 8px;     /* small rounded square, use 0 for sharp square */
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  overflow: hidden;       /* important to keep image inside square */
}

.achievement-box .icon img {
  width: 100%;
  height: 100%;
  object-fit: cover;      /* image fills the square nicely */
}


.achievement-box h4 {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 12px;
  color: #222;
}

.achievement-box p {
  font-size: 15px;
  line-height: 1.8;
  color: #555;
}

</style>

</head>

<body class="body-wrapper">

    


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
                    <div class="transparent-text"> Achievements</div>
                    <div class="page-title">
                        <h1>Our  <span>Achievements</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Our Achievements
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





<section class="achievements-area pt-120 pb-120 overflow-hidden">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-8 col-lg-9 col-12">

        <!-- Section Header -->
        <div class="section-title text-center mb-60 wow fadeInUp" data-wow-delay=".2s">
          <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
            Our Achievements
          </h6>
          <h3 class="title color-d_black mb-15">
            Celebrating Excellence & Collective Growth
          </h3>
          <p class="font-la">
            The Alumni Association of
            <strong>:contentReference[oaicite:1]{index=1}</strong>
            takes pride in its milestones and contributions to academia, society, and alumni welfare.
          </p>
        </div>

      </div>
    </div>

    <!-- Achievements Grid -->
    <div class="row g-4">

  
<?php if(!empty($achievements)): ?>
    <?php foreach($achievements as $row): ?>
        <div class="col-xl-4 col-lg-4 col-md-6">
          <div class="achievement-box wow fadeInUp" data-wow-delay=".2s">
            <div class="icon">
              <img src="<?= base_url(!empty($row['photo']) ? $row['photo'] : 'uploads/images/noimg.jpg'); ?>" 
                   alt="<?= htmlspecialchars($row['title']); ?>">
            </div>
            <h4><?= htmlspecialchars($row['title']); ?></h4>
            <p><?= nl2br(htmlspecialchars($row['description'])); ?></p>
          </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No achievements found.</p>
<?php endif; ?>

     

    </div>
  </div>
</section>












 