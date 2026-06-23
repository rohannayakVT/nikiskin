<style>
    .thankyou-section {
    font-family: 'Poppins', Arial, sans-serif;
    background: linear-gradient(135deg, #ffffff, #f3f6ff);
    border-radius: 16px;
    max-width: 650px;
    margin: 60px auto;
    padding: 70px 40px;
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08);
    position: relative;
    overflow: hidden;
}

/* subtle top border accent */
.thankyou-section::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, #e74c3c, #ff7675);
}

.thankyou-section h2 {
    font-size: 34px;
    font-weight: 700;
    color: #e74c3c;
    margin-bottom: 18px;
    letter-spacing: 0.5px;
}

.thankyou-section p {
    font-size: 17px;
    color: #555;
    line-height: 1.7;
    margin-bottom: 18px;
}

.thankyou-section strong {
    color: #2c3e50;
}

.thankyou-section a.btn-red {
    display: inline-block;
    background: linear-gradient(135deg, #e74c3c, #ff6b6b);
    color: #fff;
    padding: 14px 34px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 8px 18px rgba(231, 76, 60, 0.25);
}

.thankyou-section a.btn-red:hover {
    background: linear-gradient(135deg, #c0392b, #ff5252);
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(231, 76, 60, 0.35);
}

/* Responsive */
@media (max-width: 768px) {
    .thankyou-section {
        padding: 50px 25px;
        margin: 40px 15px;
    }

    .thankyou-section h2 {
        font-size: 26px;
    }

    .thankyou-section p {
        font-size: 15px;
    }
}

</style>
<section class="page-banner pt-xs-60 pt-sm-80 overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="page-banner__content mb-xs-10 mb-sm-15 mb-md-15 mb-20">
                    <div class="transparent-text">Thank YOu</div>
                    <div class="page-title">
                        <h1>Know About <span>JNU Odisha</span></h1>
                    </div>
                </div>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.html">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Thank You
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

<!-- Thank You Section -->
<div class="thankyou-section text-center pt-100 pb-100">
    <h2>🎉 Thank You for Registering!</h2>
    <p>Your details have been submitted successfully.</p>
     <p><strong>Please check your email</strong> for confirmation and further updates.</p>
    <p>
        Once the admin approves your request, you will be notified by email 
        and your status will be upgraded to <strong>Member</strong>.
    </p>
    <a href="<?= base_url() ?>" class="btn btn-red mt-3">Go Back to Home</a>
</div>

/*<style>*/
/*    .thankyou-section {*/
/*        font-family: Arial, sans-serif;*/
/*        background: #f9f9f9;*/
/*        border-radius: 12px;*/
/*        max-width: 600px;*/
/*        margin: 50px auto;*/
/*        padding: 60px 30px;*/
/*        box-shadow: 0 10px 30px rgba(0,0,0,0.1);*/
/*    }*/

/*    .thankyou-section h2 {*/
/*        font-size: 32px;*/
/*        color: #e74c3c;*/
/*        margin-bottom: 20px;*/
/*    }*/

/*    .thankyou-section p {*/
/*        font-size: 18px;*/
/*        color: #555;*/
/*        margin-bottom: 30px;*/
/*    }*/

/*    .thankyou-section a.btn-red {*/
/*        background: #e74c3c;*/
/*        color: #fff;*/
/*        padding: 12px 30px;*/
/*        border-radius: 6px;*/
/*        text-decoration: none;*/
/*        transition: 0.3s;*/
/*    }*/

/*    .thankyou-section a.btn-red:hover {*/
/*        background: #c0392b;*/
/*        color: #fff;*/
/*    }*/
/*</style>*/
