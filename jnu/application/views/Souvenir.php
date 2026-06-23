
<style>
    /* Souvenir Section */
.souvenir-box {
    background: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    height: 100%;
}

.souvenir-box h4 {
    color: #222;
    font-weight: 600;
}

/* PDF List */
.souvenir-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.souvenir-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
    font-family: inherit;
}

.souvenir-list li:last-child {
    border-bottom: none;
}

/* Archive link */
.souvenir-box .link {
    color: #F34677;
    font-weight: 500;
    text-decoration: none;
}

.souvenir-box .link:hover {
    text-decoration: underline;
}

/* Mobile */
@media (max-width: 767px) {
    .souvenir-box {
        margin-bottom: 30px;
    }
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
                    <div class="transparent-text">Souvenir </div>
                    <div class="page-title">
                        <h1>Souvenir <span></span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Souvenir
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




<!-- souvenir-section start -->
<section class="souvenir-page pt-120 pb-120 overflow-hidden">
    <div class="container">

        <!-- Section Header -->
        <div class="row mb-50">
            <div class="col-12 text-center wow fadeInUp" data-wow-delay=".2s">
                <div style="display: flex; justify-content: center; align-items: center; padding-top: 30px;">
   
    <h6 class="sub-title fw-500 color-red text-uppercase mb-10">
            <img src="assets/img/home/line.svg" class="img-fluid mr-10" alt="">
             Souvenir Publications
          </h6>
</div>
                <p class="font-la">
                    Annual souvenirs and members’ articles published by AAJO, JNU.
                    Latest editions are displayed below. Older publications are archived.
                </p>
            </div>
        </div>

       <div class="row">

    <!-- Souvenir Messages PDFs -->
    <div class="col-lg-6">
        <div class="souvenir-box wow fadeInUp" data-wow-delay=".3s">
            <h4 class="mb-20">Souvenir Messages (PDF)</h4>

            <ul class="souvenir-list">
                <?php if (!empty($souvenir_messages)) : ?>
                    <?php foreach ($souvenir_messages as $row) : ?>
                        <li>
                            <span><?= $row->title; ?></span>
                            <a href="<?= base_url('uploads/pdf/souvenir/'.$row->pdf); ?>"
                               target="_blank"
                               class="theme-btn btn-sm">
                                View PDF
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li>No Souvenir Messages Available</li>
                <?php endif; ?>
            </ul>

        </div>
    </div>

    <!-- Members Articles PDFs -->
    <div class="col-lg-6">
        <div class="souvenir-box wow fadeInUp" data-wow-delay=".5s">
            <h4 class="mb-20">Members’ Articles (PDF)</h4>

            <ul class="souvenir-list">
                <?php if (!empty($member_articles)) : ?>
                    <?php foreach ($member_articles as $row) : ?>
                        <li>
                            <span><?= $row->title; ?></span>
                            <a href="<?= base_url('uploads/pdf/souvenir/'.$row->pdf); ?>"
                               target="_blank"
                               class="theme-btn btn-sm">
                                View PDF
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li>No Articles Available</li>
                <?php endif; ?>
            </ul>

        </div>
    </div>

</div>


    </div>
</section>
<!-- souvenir-section end -->












