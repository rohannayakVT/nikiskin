 
<style>
    /* Uniform gallery image size */
.gallery-page .gallery-item img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    cursor: zoom-in;
}

/* Lightbox overlay */
.lightbox-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: 0.3s ease;
}

.lightbox-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Lightbox image */
.lightbox-img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 6px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
}

/* Close button */
.lightbox-close {
    position: absolute;
    top: 30px;
    right: 40px;
    font-size: 36px;
    color: #fff;
    cursor: pointer;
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
                    <div class="transparent-text">Gallery</div>
                    <div class="page-title">
                        <h1>Gallery <span></span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Gallery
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







<!-- gallery-area start -->
<section class="our-project gallery-page pb-xs-80 pt-xs-80 pt-sm-100 pb-sm-100 pt-md-100 pb-md-100 pt-120 pb-115 overflow-hidden">
    <div class="container">

        <!-- Section Title -->
        <div class="row mb-40">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                
                <h4 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
             AAJO Gallery
          </h4>
            </div>
        </div>

        <div class="row mb-minus-30">

<?php if(!empty($gallery)): ?>
<?php foreach($gallery as $row): ?>

    <div class="col-lg-4 col-sm-6">
        <div class="our-project__item gallery-item overflow-hidden mb-30 wow fadeInUp">

            <a href="<?= base_url('uploads/images/gallery/'.$row['photo']); ?>"
               class="lightbox-trigger">

                <img src="<?= base_url('uploads/images/gallery/'.$row['photo']); ?>"
                     alt="<?= htmlspecialchars($row['title']); ?>">
            </a>

            <div class="content">
                <div class="text">
                    <!-- <span class="fw-500 color-primary d-block mb-10 text-uppercase">
                        <?= date('d M Y', strtotime($row['created_date'])); ?>
                    </span> -->

                    <h5 class="title color-d_black">
                        <?= htmlspecialchars($row['title']); ?>
                    </h5>

                    <?php if(!empty($row['description'])): ?>
                        <p><?= htmlspecialchars($row['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

<?php endforeach; ?>
<?php else: ?>
    <div class="col-12 text-center">
        <p>No gallery images found.</p>
    </div>
<?php endif; ?>

</div>

    </div>
</section>
<!-- gallery-area end -->


<!-- Lightbox HTML -->
<div class="lightbox-overlay" id="lightbox">
    <span class="lightbox-close">&times;</span>
    <img class="lightbox-img" src="" alt="">
</div>













 