<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>.accordion-button::after {
    display: none; /* remove bootstrap arrow */
}

.accordion-button i {
    margin-left: auto; /* push icon to right */
    font-size: 16px;
}
.accordion-button i {
    margin-left: auto;
    transition: transform 0.3s;
}

.accordion-button:not(.collapsed) i::before {
    content: "\f068"; /* fa-minus */
}

</style>
    <div class="header-gutter home"></div>

     <!-- page-banner start -->
    <section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Aims and Objective</div>
                    <div class="page-title">
                        <h1>Aims  <span>and Objective</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('home/')?>index">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Aims and Objective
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

    

<div class="why-counter__overly overflow-hidden">
    <div class="container">
        <div class="overly"></div>
    </div>

    <!-- why-choose start -->
    <?php if(!empty($objective)): ?>

<section class="why-choose pb-xs-80 pt-xs-80 pt-sm-100 pt-md-100 pt-120 pb-100 overflow-hidden">
    <div class="container">
        <div class="row">

            <!-- Left Media -->
            <div class="col-xl-6">
                <div class="why-choose__media-wrapper d-flex flex-column wow fadeInUp" data-wow-delay=".3s">

                    <div class="why-choose__media">
                        <img src="<?= base_url($objective['photo']); ?>"
                             alt="Aims & Objectives"
                             class="img-fluid">
                    </div>

                </div>
            </div>

            <!-- Right Content -->
            <div class="col-xl-6">
                <div class="why-choose__content mt-lg-60 mt-md-50 mt-sm-40 mt-xs-35 wow fadeInUp" data-wow-delay=".5s">

                    <!-- Header -->
                    <div class="why-choose__text mb-40 mb-md-35 mb-sm-30 mb-xs-30">
                        <span class="sub-title d-block fw-500 color-primary text-uppercase mb-25">
                            <img src="<?= base_url('uploads/img/team-details/badge-line.svg'); ?>"
                                 class="img-fluid mr-10"
                                 alt="">
                            Aims & Objectives
                        </span>

                        <h2 class="title color-pd_black">
                            <?= $objective['title']; ?>
                        </h2>

                        <?php if(!empty($objective[''])): ?>
                            <p class="mt-15">
                                <?= $objective['description']; ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Aims -->
                    <div class="why-choose__item-wrapper d-grid justify-content-between">

                        <!-- Aim 1 -->
                        <?php if(!empty($objective['title1'])): ?>
                        <div class="why-choose__item">
                            <div class="icon mb-15 color-primary">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <h5 class="title color-d_black fw-500 mb-10">
                                <?= $objective['title1']; ?>
                            </h5>
                            <div class="description font-la">
                                <p><?= $objective['content']; ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Aim 2 -->
                        <?php if(!empty($objective['title2'])): ?>
                        <div class="why-choose__item">
                            <div class="icon mb-15 color-primary">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <h5 class="title color-d_black fw-500 mb-10">
                                <?= $objective['title2']; ?>
                            </h5>
                            <div class="description font-la">
                                <p><?= $objective['content2']; ?></p>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>

                    <!-- FAQ -->
                    <div class="faq mt-30" id="faq">

                        <?php if(!empty($objective['question'])): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq-h-1">
                                <button class="accordion-button"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq-1"
                                        aria-expanded="true">
                                    <span class="me-2">01.</span>
                                    <?= $objective['question']; ?>
                                    <i class="fa fa-plus ms-auto"></i>
                                </button>
                            </h2>
                            <div id="faq-1" class="accordion-collapse collapse show">
                                <div class="accordion-body">
                                    <p><?= $objective['answer']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($objective['question2'])): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq-h-2">
                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq-2">
                                    <span class="me-2">02.</span>
                                    <?= $objective['question2']; ?>
                                    <i class="fa fa-plus ms-auto"></i>
                                </button>
                            </h2>
                            <div id="faq-2" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <p><?= $objective['answer2']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if(!empty($objective['question3'])): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq-h-3">
                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq-3">
                                    <span class="me-2">03.</span>
                                    <?= $objective['question3']; ?>
                                    <i class="fa fa-plus ms-auto"></i>
                                </button>
                            </h2>
                            <div id="faq-3" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <p><?= $objective['answer3']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                    <!-- FAQ End -->

                </div>
            </div>

        </div>
    </div>
</section>

<?php endif; ?>

    <!-- why-choose end -->

    <!-- counter-area start -->
   
    <!-- counter-area end -->
</div>


<!-- digital-area start -->

<!-- digital-area end -->























      