<style>

      /**/

     .slider-containerr {
  max-width: 1505px;
  width: 100%;
  margin: 65px auto;
  position: relative;
  overflow: hidden;
}

.slider {
  width: 100%;
  height: 654px;
  position: relative;
}

.slide {
  width: 100%;
  height: 100%;
  position: absolute;
  opacity: 0;
  transition: opacity 0.5s ease-in-out;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  padding: 20px;
  text-align: center;
  color: white;

  /* ✅ Always fill, no black gaps */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

.slide.active {
  opacity: 1;
}

.slide:nth-child(1) {
  background-image: url("<?= base_url('uploads/')?>images/b1.jpg");
}

.slide:nth-child(2) {
  background-image: url("<?= base_url('uploads/')?>images/b2.jpg");
}

.slide:nth-child(3) {
  background-image: url("<?= base_url('uploads/')?>images/b3.jpg");
}

.slide h2 {
  font-size: 2.5em;
  margin-bottom: 20px;
  font-family: Arial, sans-serif;
  color: red;
}

.slide p {
  font-size: 1.2em;
  max-width: 600px;
  line-height: 1.6;
  margin-bottom: 20px;
  font-family: Arial, sans-serif;
}

.slide-button {
  padding: 10px 20px;
  font-size: 1.1em;
  background-color: white;
  color: #333;
  border: none;
  border-radius: 0px 20px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.slide-button:hover {
  background-color: #333;
  color: white;
}

.navigation-buttons {
  position: absolute;
  bottom: 30px;
  left: 50%;
  transform: translateX(-50%);
  display: flex;
  gap: 10px;
}

.nav-btn {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  border: 2px solid white;
  background: transparent;
  cursor: pointer;
  transition: all 0.3s ease;
}

.nav-btn.active {
  background: white;
}

.prev-btn,
.next-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255, 255, 255, 0.3);
  color: white;
  padding: 10px 15px;
  border: none;
  cursor: pointer;
  font-size: 18px;
  border-radius: 5px;
  transition: all 0.3s ease;
}

.prev-btn {
  left: 20px;
}
.next-btn {
  right: 20px;
}

.prev-btn:hover,
.next-btn:hover {
  background: rgba(255, 255, 255, 0.5);
}

/* 📱 Responsive adjustments */
@media (max-width: 768px) {
  .slider {
    height: 400px; /* adjust for tablets */
  }

  .slide h2 {
    font-size: 1.8em;
  }

  .slide p {
    font-size: 1em;
    padding: 0 20px;
  }

  .prev-btn,
  .next-btn {
    padding: 8px 12px;
    font-size: 16px;
  }
}

@media (max-width: 480px) {
  .slider {
    height: 300px; /* adjust for mobile */
  }

  .slide h2 {
    font-size: 1.5em;
  }

  .slide p {
    font-size: 0.9em;
  }

  .prev-btn,
  .next-btn {
    padding: 6px 10px;
    font-size: 14px;
  }
}

/* bottom image styling */
.bt_bb_section_bottom_section_coverage_image {
  margin-left: -19px;
  width: 1652px;
  margin-top: 178px;
}

@media (max-width: 768.98px) {
  .bt_bb_section_bottom_section_coverage_image img {
    display: none;
  }
}


      /**/

      .guide-section {
        /* background-color: #fff5f5; */
        /*background-color: #f4f4f4;*/
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 60px 20px;
        position: relative;
        overflow: hidden;
        margin-top: -286px;
      }

      .containerr {
        max-width: 800px;
        text-align: center;
        position: relative;
        z-index: 1;
      }

      .sparkle-icon {
        width: 40px;
        height: 40px;
        margin-bottom: 30px;
        color: #582424;
      }

      .title {
        color: #582424;
        font-size: 3.2rem;
        margin-bottom: 25px;
        line-height: 1.2;
        font-weight: bold;
      }

      .description {
        color: #6b4f4f;
        font-size: 1.2rem;
        line-height: 1.6;
        margin-bottom: 35px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
      }

      .learn-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #582424;
        color: white;
        padding: 15px 35px;
        text-decoration: none;
        /* border-radius: 5px; */
        border-radius: 0px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
      }

      .learn-more-btn:hover {
        background-color: #6b4f4f;
        transform: translateY(-2px);
      }

      .arrow-icon {
        transition: transform 0.3s ease;
      }

      .learn-more-btn:hover .arrow-icon {
        transform: translateX(5px);
      }

      /* Decorative background elements */
      .bg-shape {
        position: absolute;
        background-color: #ffe4e4;
        border-radius: 50%;
        z-index: 0;
      }

      .shape1 {
        width: 200px;
        height: 200px;
        top: -100px;
        left: -100px;
        opacity: 0.5;
        display: none;
      }

      .shape2 {
        width: 150px;
        height: 150px;
        bottom: -50px;
        right: -50px;
        opacity: 0.3;
      }

      @media (max-width: 768px) {
        .guide-section {
          padding: 40px 20px;
          margin-top: -120px;
        }


        .title {
          font-size: 2.2rem;
          margin-bottom: 20px;
        }

        .description {
          font-size: 1rem;
          padding: 0 15px;
          margin-bottom: 30px;
        }

        .sparkle-icon {
          width: 30px;
          height: 30px;
          margin-bottom: 20px;
        }

        .learn-more-btn {
          padding: 12px 30px;
        }

        .shape1,
        .shape2 {
          width: 100px;
          height: 100px;
        }
      }
      /**/
      .features-section {
        padding: 80px 20px;
        background-color: #ffffff;
      }

      .features-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
        margin-top: -90px;
      }

      .feature-card {
        flex: 1;
        /* min-width: 300px; */
        /* max-width: 350px; */
        text-align: center;
        padding: 40px 20px;
        /* border-radius: 30px; */
        border-radius: 200px;
        width: 380px;
        height: 471px;
        transition: transform 0.3s ease;
      }

      .feature-card:nth-child(1) {
        /* background-color: #fff5e6; */
        background-color: #fff0f0;
      }

      .feature-card:nth-child(2) {
        background-color: #fff0f0;
      }

      .feature-card:nth-child(3) {
        /* background-color: #f8f8f8; */
        background-color: #fff0f0;
      }

      .feature-card:hover {
        transform: translateY(-5px);
      }

      .icon-container {
        width: 60px;
        height: 60px;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 57px;
      }

      .icon {
        width: 30px;
        height: 30px;
        stroke: #582424;
        stroke-width: 1.5;
      }

      .feature-title {
        color: #582424;
        font-size: 1.5rem;
        margin-bottom: 15px;
        font-weight: 600;
      }

      .feature-description {
        color: #6b4f4f;
        font-size: 1rem;
        line-height: 1.6;
        margin: 0 auto;
        max-width: 280px;
      }

      @media (max-width: 768px) {
        .features-section {
          padding: 40px 20px;
        }

        .features-container {
          gap: 20px;
        }

        .feature-card {
          min-width: 100%;
          padding: 30px 20px;
        }

        .feature-title {
          font-size: 1.3rem;
        }

        .feature-description {
          font-size: 0.95rem;
        }

        .icon-container {
          width: 50px;
          height: 50px;
          margin-bottom: 15px;
        }

        .icon {
          width: 25px;
          height: 25px;
        }
      }
      /**/
      .services-section {
        background-color: #3d2222;
        padding: 80px 20px;
        color: white;
      }

      .services-container {
        max-width: 1200px;
        margin: 0 auto;
      }

      .services-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 50px;
        gap: 30px;
      }

      .services-title {
        color: #ff8370;
        font-size: 3rem;
        max-width: 300px;
      }

      .services-description {
        max-width: 500px;
        line-height: 1.6;
        color: #ffb4a4;
      }

      .view-all-btn {
        background-color: white;
        color: #3d2222;
        padding: 12px 24px;
        text-decoration: none;
        /* border-radius: 5px; */
        border-radius: 0px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
      }

      .view-all-btn:hover {
        background-color: #ff8370;
        color: white;
      }

      .services-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-top: 40px;
      }

      .service-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        aspect-ratio: 1;
        cursor: pointer;
      }

      .service-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
      }

      .service-card:hover .service-image {
        transform: scale(1.05);
      }

      .service-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
      }

      .service-title {
        color: white;
        font-size: 1.5rem;
        margin-bottom: 10px;
      }

      @media (max-width: 1024px) {
        .services-grid {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 768px) {
        .services-section {
          padding: 40px 20px;
        }

        .services-header {
          flex-direction: column;
          margin-bottom: 30px;
        }

        .services-title {
          font-size: 2.5rem;
          max-width: 100%;
        }

        .services-description {
          max-width: 100%;
        }

        .services-grid {
          grid-template-columns: 1fr;
          gap: 20px;
        }

        .service-card {
          aspect-ratio: 16/9;
        }
      }
      /**/
      .transformation-section {
        padding: 80px 20px;
        background-color: #fff5f5;
      }

      .containerrr {
        max-width: 1200px;
        margin: 0 auto;
      }

      .section-title {
        text-align: center;
        color: #582424;
        font-size: 2.5rem;
        margin-bottom: 60px;
      }

      .transformations-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 40px;
      }

      .transformation-case {
        position: relative;
      }

      .treatment-tag {
        position: absolute;
        top: -20px;
        left: 20px;
        background-color: #ff7f6b;
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        z-index: 1;
      }

      .before-after-container {
        display: flex;
        gap: 20px;
      }

      .image-container {
        flex: 1;
        position: relative;
      }

      .transformation-image {
        width: 100%;
        height: auto;
        border-radius: 30px;
        display: block;
      }

      .image-label {
        text-align: center;
        color: #582424;
        font-size: 1.2rem;
        font-weight: 600;
        margin-top: 15px;
      }

      @media (max-width: 768px) {
        .transformation-section {
          padding: 60px 15px;
        }

        .section-title {
          font-size: 2rem;
          margin-bottom: 40px;
        }

        .transformations-grid {
          grid-template-columns: 1fr;
          gap: 60px;
        }

        .before-after-container {
          flex-direction: column;
          gap: 30px;
        }

        .treatment-tag {
          font-size: 0.8rem;
          padding: 6px 12px;
        }

        .image-label {
          font-size: 1rem;
          margin-top: 10px;
        }
      }

      /* Animation on hover */
      .transformation-case:hover .transformation-image {
        transform: scale(1.02);
        transition: transform 0.3s ease;
      }

      /* Additional styles for the icon in treatment tag */
      .icon {
        width: 16px;
        height: 16px;
      }
      /**/
      .containerer {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem;
      }

      .heroo {
        background-color: #ffe4e1;
        padding: 3rem 1rem;
        /* border-radius: 16px; */
        border-radius: 183px;
        margin-bottom: 4rem;
        text-align: center;
      }

      .heroo-content {
        max-width: 600px;
        margin: 0 auto;
      }

      h1 {
        font-size: 2.5rem;
        color: #333;
        margin-bottom: 1rem;
      }

      .subtitle {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 2rem;
      }

      .cta-button {
        display: inline-block;
        background-color: #ff6b6b;
        color: white;
        padding: 1rem 2rem;
        /* border-radius: 50px; */
        border-radius: 0px 20px;
        text-decoration: none;
        font-weight: 600;
        transition: background-color 0.3s ease;
      }

      .cta-button:hover {
        background-color: #ff5252;
      }

      .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
        text-align: center;
      }

      .stat-item {
        padding: 1.5rem;
      }

      .stat-number {
        font-size: 2rem;
        font-weight: bold;
        color: #ff6b6b;
        margin-bottom: 0.5rem;
      }

      .stat-text {
        font-size: 0.9rem;
        color: #666;
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .containerer {
          padding: 1rem;
        }

        .heroo {
          padding: 2rem 1rem;
          margin-bottom: 2rem;
        }

        h1 {
          font-size: 2rem;
        }

        .stats {
          grid-template-columns: 1fr;
          gap: 1.5rem;
        }

        .stat-item {
          padding: 1rem;
        }
      }

      @media (max-width: 480px) {
        h1 {
          font-size: 1.8rem;
        }

        .subtitle {
          font-size: 1rem;
        }

        .cta-button {
          padding: 0.8rem 1.6rem;
          font-size: 0.9rem;
        }
      }
      /*--------------------------------------our client love their results--------------------------------------------------------------*/

      .conttainer {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 30px;
      }

      /* Testimonials Section */
      .testimonials-section {
        background-color: #fff5f0;
        border-radius: 20px;
        padding: 40px;
        width: 990px;
        margin-left: -80px;
      }

      .testimonials-section h2 {
        font-size: 32px;
        margin-bottom: 40px;
        color: #333;
      }

      .testimonial-slider {
        position: relative;
        overflow: hidden;
      }

      .testimonials-container {
        display: flex;
        transition: transform 0.5s ease;
      }

      .testimonial {
        min-width: 100%;
        display: flex;
        gap: 30px;
        align-items: center;
        padding: 20px;
      }

      .testimonial img {
        width: 200px;
        height: 200px;
        border-radius: 10px;
        object-fit: cover;
      }

      .testimonial-content {
        flex: 1;
      }

      .testimonial-text {
        font-size: 18px;
        line-height: 1.6;
        margin-bottom: 20px;
        color: #333;
      }

      .client-name {
        font-weight: bold;
        font-size: 20px;
        color: #333;
      }

      .slider-buttons {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
      }

      .slider-btn {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #ddd;
        cursor: pointer;
        border: none;
      }

      .slider-btn.active {
        background-color: #4a2828;
      }

      /* Certifications Section */
      .certifications-section {
        background-color: #3a1f1f;
        border-radius: 20px;
        padding: 40px;
        color: white;
      }

      .certifications-section h2 {
        font-size: 28px;
        margin-bottom: 30px;
      }

      .certificate-card {
        background-color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
      }

      .certificate-card img {
        width: 100%;
        height: auto;
        border-radius: 5px;
      }

      /* Responsive Design */
      @media (max-width: 968px) {
        .conttainer {
          grid-template-columns: 1fr;
        }

        .testimonial {
          flex-direction: column;
          text-align: center;
        }

        .testimonial img {
          width: 150px;
          height: 150px;
        }
      }

      @media (max-width: 480px) {
        .testimonials-section,
        .certifications-section {
          padding: 20px;
        }

        .testimonials-section h2,
        .certifications-section h2 {
          font-size: 24px;
        }

        .testimonial-text {
          font-size: 16px;
        }
      }
      @media (max-width: 768px) {
        .testimonials-section {
          background-color: #fff5f0;
          border-radius: 20px;
          padding: 40px;
          width: 359px;
          margin-left: -25px;
        }
      }
      /*---------------------------------------Book an appointment------------------------------------*/
      .container-c {
        display: flex;
        width: 100%;
        max-width: 1200px;
        margin: auto;
        padding: 20px;
        gap: 40px;
      }

      .image-section {
        flex: 1;
      }

      .image-section img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* border-radius: 12px; */
        border-radius: 0px 100px 0px 0px;
      }

      .form-section {
        flex: 1;
        background: #ffe4e1;
        padding: 40px;
        border-radius: 12px;
      }

      .form-title {
        font-size: 24px;
        color: #333;
        margin-bottom: 30px;
      }

      .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
      }

      .form-field {
        margin-bottom: 20px;
      }

      input,
      select,
      textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: white;
        font-size: 16px;
      }

      textarea {
        height: 100px;
        resize: vertical;
      }

      .submit-btn {
        background: #ff6347;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: background 0.3s;
      }

      .submit-btn:hover {
        background: #ff4500;
      }

      @media (max-width: 768px) {
        .container-c {
          flex-direction: column;
        }

        .form-grid {
          grid-template-columns: 1fr;
        }

        .form-section {
          padding: 20px;
        }
      }
      /*---------------------------------------------Skincare tips & insights------------------------------------------------------------------------*/
      .headerr {
        text-align: center;
        color: #582c3e;
        margin: 40px 0;
      }

      .ccontainer {
        max-width: 1200px;
        margin: 0 auto;
      }

      .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
      }

      .blog-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
      }

      .blog-card:hover {
        transform: translateY(-5px);
      }

      .blog-image {
        /* width: 100%; */
        /* height: 250px; */
        width: 380px;
        height: 439px;
        border-radius: 100px 0px 0px 0px;
        object-fit: cover;
      }

      .blog-content {
        padding: 20px;
      }

      .blog-title {
        color: #582c3e;
        font-size: 18px;
        margin-bottom: 10px;
        line-height: 1.4;
      }

      .blog-date {
        color: #666;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
      }

      .date-icon {
        width: 16px;
        height: 16px;
      }

      @media (max-width: 1024px) {
        .blog-grid {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 768px) {
        .blog-grid {
          grid-template-columns: 1fr;
        }

        .headerr {
          font-size: 24px;
          margin: 20px 0;
        }

        body {
          padding: 10px;
        }
      }
      /*----------------------------------------------sliding image--------------------------------------------------------------------------------------*/
      .slider-container {
        width: 100%;
        overflow: hidden;
        position: relative;
      }

      .sliderr {
        display: flex;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        -ms-overflow-style: none;
        scrollbar-width: none;
      }

      .sliderr::-webkit-scrollbar {
        display: none;
      }

      .slide1 {
        flex: 0 0 auto;
        width: 300px;
        height: 400px;
        margin-right: 15px;
        scroll-snap-align: start;
        border-radius: 10px;
        overflow: hidden;
      }

      .slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      @media (min-width: 768px) {
        .slide1 {
          width: 250px;
          height: 300px;
        }
      }

      @media (max-width: 767px) {
        .slide1 {
          width: 200px;
          height: 250px;
        }
      }
      /*------------------------------------------------------footer--------------------------------------------------------------------------------*/
      /* body {
            background: linear-gradient(45deg, #4a2828, #3a1f1f);
            color: white;
        } */

     
    </style>
  </head>
  <body>


    <!----------------------------------------------------------------------------->
    <!-- <section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-title">Glow naturally with skinn care</h1>
            <p class="hero-description">Our skincare line is crafted with pure, high-quality ingredients for visible results.</p>
            <a href="#appointment" class="cta-button">
                <svg class="phone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                </svg>
                Book an appointment
            </a>
        </div>
        <div class="hero-image">
            <img src="rectangle-110.png" alt="Skincare Professional">
        </div>
    </div>
</section> -->
    <div class="slider-containerr">
      <div class="slider">
        <div class="slide active">
          <!-- <h2>Glow naturally with skinn care</h2> -->
          <!-- <p>
              Our skincare line is crafted with pure, high-quality ingredients
              for visible results.
            </p> -->
          <!-- <button
            class="slide-button"
            style="background-color: #582424; color: #ddd"
          >
            <i class="fa-solid fa-phone"></i> Book an appointment
          </button> -->

          <div class="bt_bb_section_bottom_section_coverage_image">
            <img
              src="<?= base_url('uploads/')?>images/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
          </div>
        </div>

        <div class="slide">
          <!-- <h2>Glow naturally with skinn care</h2> -->

          <!-- <p>
            Our skincare line is crafted with pure, high-quality ingredients for
            visible results.
          </p> -->
          <!-- <button
            class="slide-button"
            style="background-color: #582424; color: #ddd"
          >
            <i class="fa-solid fa-phone"></i> Book an appointment
          </button> -->

          <div class="bt_bb_section_bottom_section_coverage_image">
            <img
              src="<?= base_url('uploads/')?>images/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
          </div>
        </div>
        <div class="slide">
          <!-- <h2>Glow naturally with skinn care</h2> -->
          <!-- <p>
            Our skincare line is crafted with pure, high-quality ingredients for
            visible results.
          </p> -->
          <!-- <button
            class="slide-button"
            style="background-color: #582424; color: #ddd"
          >
            <i class="fa-solid fa-phone"></i> Book an appointment
          </button> -->

          <div class="bt_bb_section_bottom_section_coverage_image">
            <img
              src="<?= base_url('uploads/')?>images/bgn-cover-bottom-3.png"
              alt="bt_bb_section_bottom_section_coverage_image"
            />
          </div>
        </div>
      </div>

      <button class="prev-btn">❮</button>
      <button class="next-btn">❯</button>

      <div class="navigation-buttons">
        <button class="nav-btn active"></button>
        <button class="nav-btn"></button>
        <button class="nav-btn"></button>
      </div>
    </div>

    <script>
      const slides = document.querySelectorAll(".slide");
      const navBtns = document.querySelectorAll(".nav-btn");
      const prevBtn = document.querySelector(".prev-btn");
      const nextBtn = document.querySelector(".next-btn");
      let currentSlide = 0;

      function showSlide(n) {
        slides.forEach((slide) => slide.classList.remove("active"));
        navBtns.forEach((btn) => btn.classList.remove("active"));

        currentSlide = (n + slides.length) % slides.length;
        slides[currentSlide].classList.add("active");
        navBtns[currentSlide].classList.add("active");
      }

      prevBtn.addEventListener("click", () => showSlide(currentSlide - 1));
      nextBtn.addEventListener("click", () => showSlide(currentSlide + 1));

      navBtns.forEach((btn, index) => {
        btn.addEventListener("click", () => showSlide(index));
      });

      // Auto-advance slides every 5 seconds
      setInterval(() => showSlide(currentSlide + 1), 5000);
    </script>
    <!---------------------------------------------------------------------------------------->

    <section class="guide-section">
      <!-- Background decorative shapes -->
      <div class="bg-shape shape1"></div>
      <div class="bg-shape shape2"></div>

      <div class="containerr">
        <!-- Sparkle icon -->
        <!-- <svg class="sparkle-icon" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2l2.4 7.2H22l-6 4.8 2.4 7.2-6-4.8-6 4.8 2.4-7.2-6-4.8h7.6z"/>
        </svg> -->
        <img class="group-1" src="<?= base_url('uploads/')?>images/group-10.svg" />

        <h1 class="title">The ultimate guide to radiant beauty</h1>
        <p class="description">
          At Skinn Care, we believe that healthy skin starts with pure,
          effective ingredients. Our journey began with a simple mission
        </p>

        <a href="<?= base_url('home/')?>about" class="learn-more-btn">
          Learn more
          <svg
            class="arrow-icon"
            width="20"
            height="20"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </a>
      </div>
    </section>

    <!------------------------------------------------------------------------------------------------------------>
    <section class="features-section">
  <div class="features-container">
    <div class="feature-card">
      <div class="icon-container">
        <img class="vials" src="<?= base_url('uploads/')?>images/vials0.svg" />
      </div>
      <h3 class="feature-title">Clean ingredients</h3>
      <p class="feature-description">
        We prioritize high-quality, natural ingredients that are safe and
        effective for your skin.
      </p>
    </div>

    <div class="feature-card">
      <div class="icon-container">
        <img class="eye-dropper" src="<?= base_url('uploads/')?>images/eye-dropper0.svg" />
      </div>
      <h3 class="feature-title">Sustainable beauty</h3>
      <p class="feature-description">
        Our eco-conscious approach ensures that our products are kind to the
        environment and your skin.
      </p>
    </div>

    <div class="feature-card">
      <div class="icon-container">
        <img class="shield-check" src="<?= base_url('uploads/')?>images/shield-check0.svg" />
      </div>
      <h3 class="feature-title">Dermatologist-approved</h3>
      <p class="feature-description">
        Each formula is rigorously tested for purity and efficacy, so you
        can trust what goes on your skin.
      </p>
    </div>

    <!-- New 4th Feature Card -->
    <div class="feature-card" style="background-color: #fff0f0">
      <div class="icon-container">
        <img class="shield-check" src="<?= base_url('uploads/')?>images/vials0.svg" />
      </div>
      <h3 class="feature-title">Hydration First</h3>
      <p class="feature-description">
        Each formula is rigorously tested for purity and efficacy, so you
        can trust what goes on your skin.
      </p>
    </div>
  </div>
</section>

    <!------------------------------------------------------------------------------------->
    <section class="services-section">
      <div class="services-container">
        <div class="services-header">
          <h2 class="services-title">Our skincare services</h2>
          <p class="services-description">
            Whether you're new to skincare or a seasoned pro, our services are
            here to help you achieve your healthiest skin. Explore our tailored
            offerings below.
          </p>
          <a href="<?= base_url('home/')?>service" class="view-all-btn">View all services →</a>
        </div>

        <div class="services-grid">
          <div class="service-card">
            <img src="<?= base_url('uploads/')?>images/m.jpg" alt="Facial Treatment" class="service-image" />
            <div class="service-content">
              <h3 class="service-title">Facial treatments</h3>
            </div>
          </div>

          <div class="service-card">
            <img src="<?= base_url('uploads/')?>images/1.jpg" alt="Body Treatments" class="service-image" />
            <div class="service-content">
              <h3 class="service-title">Body treatments</h3>
            </div>
          </div>

          <div class="service-card">
            <img src="<?= base_url('uploads/')?>images/7.jpg" alt="Hydration Therapy" class="service-image" />
            <div class="service-content">
              <h3 class="service-title">Hydration therapy</h3>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!---------------------------------------------------------------------------------------------------------->
    <section class="transformation-section">
      <div class="container">
        <h2 class="section-title">See the transformation</h2>

        <div class="transformations-grid">
          <!-- First transformation case -->
          <div class="transformation-case">
            <div class="treatment-tag">
              <svg
                class="icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
              >
                <circle cx="12" cy="12" r="10" />
                <path d="M12 8v8m-4-4h8" />
              </svg>
              Face treatments
            </div>
            <div class="before-after-container">
              <div class="image-container">
                <img
                  src="<?= base_url('uploads/')?>images/rectangle-300.png"
                  alt="Before Treatment"
                  class="transformation-image"
                />
                <p class="image-label">Before</p>
              </div>
              <div class="image-container">
                <img
                  src="<?= base_url('uploads/')?>images/rectangle-280.png"
                  alt="After Treatment"
                  class="transformation-image"
                />
                <p class="image-label">After</p>
              </div>
            </div>
          </div>

          <!-- Second transformation case -->
          <div class="transformation-case">
            <div class="treatment-tag">
              <svg
                class="icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
              >
                <circle cx="12" cy="12" r="10" />
                <path d="M12 8v8m-4-4h8" />
              </svg>
              Face treatments
            </div>
            <div class="before-after-container">
              <div class="image-container">
                <img
                  src="<?= base_url('uploads/')?>images/rectangle-301.png"
                  alt="Before Treatment"
                  class="transformation-image"
                />
                <p class="image-label">Before</p>
              </div>
              <div class="image-container">
                <img
                  src="<?= base_url('uploads/')?>images/rectangle-281.png"
                  alt="After Treatment"
                  class="transformation-image"
                />
                <p class="image-label">After</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <br /><br />
    <!------------------------------------------------------------------------------------------------------>
    <div class="containerer">
      <section class="heroo">
        <div class="heroo-content">
          <h1>Ready for radiant skin?</h1>
          <p class="subtitle">
            Book your personalized skincare session today and discover your
            natural glow.
          </p>
          <a href="<?= base_url('home/')?>appointment" class="cta-button">
            <i class="fa-solid fa-phone"></i> Schedule appointment</a
          >
        </div>
      </section>

      <section class="stats">
        <div class="stat-item">
          <div class="stat-number">5,000+</div>
          <p class="stat-text">
            Satisfied clients who trust us with their skincare
          </p>
        </div>
        <div class="stat-item">
          <div class="stat-number">10+</div>
          <p class="stat-text">Years providing expert skincare solutions</p>
        </div>
        <div class="stat-item">
          <div class="stat-number">20,000+</div>
          <p class="stat-text">Transformative treatments completed with care</p>
        </div>
      </section>
    </div>
    <!----------------------------------------------------------------------------------------------------------->
    <!-- <div class="containe">
    <div class="testimonial-section">
        <div class="testimonial-header">
            <h2>Our clients love their results</h2>
        </div>
        <div class="testimonial-slider">
            <div class="testimonials">
                <div class="testimonial">
                    <div class="testimonial-content">
                        <div class="client-image">
                            <img src="rectangle-341.png" alt="Client">
                        </div>
                        <div class="client-text">
                            <p>"I am so grateful I found this service! The results have been amazing and very powerful. I highly recommend trying it!"</p>
                            <p class="client-name">Emma T.</p>
                        </div>
                    </div>
                </div>
            </div>

            

            
            ------- <div class="slider-controls">
                <button class="slider-btn prev-btn">←</button>
                <button class="slider-btn next-btn">→</button>
            </div> ------
        </div>
    </div>
    <div class="certifications">
        <h3>Certifications</h3>
        <div class="cert-grid">
            <div class="cert-card">
                <img src="image-60.png" alt="Certificate">
            </div>
            <div class="cert-card">
                <img src="image-70.png" alt="Certificate">
            </div>
        </div>
    </div>
</div> -->

    <div class="conttainer">
      <div class="testimonials-section">
        <h2 style="color: #582424">Our clients love their results</h2>
        <div class="testimonial-slider">
          <div class="testimonials-container">
            <div class="testimonial">
              <img src="<?= base_url('uploads/')?>images/rectangle-342.png" alt="PRIYA M." />
              <div class="testimonial-content">
                <p class="testimonial-text">
                  "I am so grateful I found this service! The results have been
                  amazing and very powerful. I highly recommend trying it!"
                </p>
                <p class="client-name">Priyanka</p>
              </div>
            </div>
            <div class="testimonial">
              <img src="<?= base_url('uploads/')?>images/p.jpg" alt="Barsha B." />
              <div class="testimonial-content">
                <p class="testimonial-text">
                  "The treatments have transformed my skin completely. I've
                  never felt more confident!"
                </p>
                <p class="client-name">Barsha</p>
              </div>
            </div>
            <div class="testimonial">
              <img src="<?= base_url('uploads/')?>images/p2.jpg" alt="Lisa" />
              <div class="testimonial-content">
                <p class="testimonial-text">
                  "Professional service with amazing results. My skin has never
                  looked better!"
                </p>
                <p class="client-name">Lisa</p>
              </div>
            </div>
          </div>
          <div class="slider-buttons">
            <button class="slider-btn active" onclick="showSlide(0)"></button>
            <button class="slider-btn" onclick="showSlide(1)"></button>
            <button class="slider-btn" onclick="showSlide(2)"></button>
          </div>
        </div>
      </div>

      <div class="certifications-section">
        <h2>Certifications</h2>
        <div class="certificate-card">
          <img src="<?= base_url('uploads/')?>images/image-60.png" alt="Best Skincare Certificate" />
        </div>
        <div class="certificate-card">
          <img src="<?= base_url('uploads/')?>images/image-70.png" alt="Best Skincare Certificate" />
        </div>
      </div>
    </div>

    <script>
      let currentSlide1 = 0;
      const slidesContainer = document.querySelector(".testimonials-container");
      const buttons = document.querySelectorAll(".slider-btn");
      const totalSlides = document.querySelectorAll(".testimonial").length;

      function showSlide1(index) {
        currentSlide1 = index;
        slidesContainer.style.transform = `translateX(-${
          currentSlide1 * 100
        }%)`;

        // Update active button
        buttons.forEach((btn, i) => {
          btn.classList.toggle("active", i === currentSlide1);
        });
      }

      // Auto-advance slides every 5 seconds
      setInterval(() => {
        currentSlide1 = (currentSlide + 1) % totalSlides;
        showSlide1(currentSlide1);
      }, 5000);
    </script>
    <br /><br />
    <!------------------------------------------------------------------------------------------------------------>

    <div class="container-c">
      <div class="image-section">
        <img src="<?= base_url('uploads/')?>images/2.jpg" alt="Spa treatment" />
      </div>
      <div class="form-section">
        <h2 class="form-title" style="color: #582424; text-align: center">
          Book an appointment
        </h2>
        <!--<form>-->
          <?php echo form_open(base_url('home/index_form'), ['class' => 'form-horizontal', 'enctype' => 'multipart/form-data']); ?>
          <?php if (isset($_REQUEST['status'])): ?>
    <div class="alert alert-success" style="color: green;">
        <strong>Thank you!</strong> Your form has been submitted successfully.
    </div>
<?php endif; ?>
          <div class="form-grid">
            <!--<div class="form-field">-->
            <!--  <input type="text" placeholder="Full name" required />-->
            <!--</div>-->
              <div class="form-group">
  <label class="form-label" for="name"></label>
  <input type="text" id="name" name="name" class="form-input" placeholder="Name" required>
</div>
            <!--<div class="form-field">-->
            <!--  <input type="tel" placeholder="Phone number" required />-->
            <!--</div>-->
             <div class="form-group">
    <label for="email"></label>
    <input type="email" id="email" name="email" class="form-input" placeholder="Email address" maxlength="400" required>
</div>
            <!--<div class="form-field">-->
            <!--  <input type="date" required />-->
            <!--</div>-->
             <div class="form-group">
    <label for="date"></label>
    <input type="date" class="form-control" id="date" name="date" required>
</div>
            <!--<div class="form-field">-->
            <!--  <input type="email" placeholder="Email" required />-->
            <!--</div>-->
             <div class="form-group">
    <label for="time"></label>
    <input type="time" class="form-control" id="time" name="time" required>
</div>
            <!--<div class="form-field">-->
            <!--  <select required>-->
            <!--    <option value="" disabled selected>Select service</option>-->
            <!--    <option>Massage Therapy</option>-->
            <!--    <option>Facial Treatment</option>-->
            <!--    <option>Body Scrub</option>-->
            <!--  </select>-->
            <!--</div>-->
             <div class="form-group">
    <label for="service"></label>
    <select class="form-control" id="service" name="type" required>
        <option value="">Select a service</option>
        <option value="facial">Facial Treatment</option>
        <option value="massage">Face Massage</option>
        <option value="consultation">Skin Consultation</option>
        <option value="treatment">Special Treatment</option>
    </select>
</div>
            <!--<div class="form-field">-->
            <!--  <input type="time" required />-->
            <!--</div>-->
          </div>
          <!--<div class="form-field">-->
          <!--  <textarea placeholder="Message"></textarea>-->
          <!--</div>-->
          <br>
          <!--<button type="submit" class="submit-btn">Submit</button>-->
           <div class="form-group">
    <input type="submit" name="submit" value="Book Appointment" class="submit-btn">
</div>
        <!--</form>-->
      </div>
    </div>
     <?php echo form_close(); ?>
    <br /><br />
    <!------------------------------------------------------------------------------------------------------------------------------------->
    <div class="ccontainer">
      <h1 class="headerr">Skincare tips & insights</h1>
      <div class="blog-grid">
        <article class="blog-card">
          <img src="<?= base_url('uploads/')?>images/3.jpg" alt="Winter skincare" class="blog-image" />
          <div class="blog-content">
            <h2 class="blog-title">The ultimate guide to winter skincare</h2>
            <div class="blog-date">
              <span>📅</span>
              <time>November 3, 2024</time>
            </div>
          </div>
        </article>

        <article class="blog-card">
          <img src="<?= base_url('uploads/')?>images/4.jpg" alt="Anti-aging ingredients" class="blog-image" />
          <div class="blog-content">
            <h2 class="blog-title">
              Top 5 anti-aging ingredients you need to know
            </h2>
            <div class="blog-date">
              <span>📅</span>
              <time>November 3, 2024</time>
            </div>
          </div>
        </article>

        <article class="blog-card">
          <img src="<?= base_url('uploads/')?>images/5.jpg" alt="Skincare myths" class="blog-image" />
          <div class="blog-content">
            <h2 class="blog-title">Common skincare myths – debunked!</h2>
            <div class="blog-date">
              <span>📅</span>
              <time>November 3, 2024</time>
            </div>
          </div>
        </article>
      </div>
    </div>
    <br /><br /><br />
    <!-----------------------------------------------------sliding image-------------------------------------------------------------------------------------->
    <div class="slider-container">
      <div class="sliderr">
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-410.png" alt="Facial treatment" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-420.png" alt="Skincare" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-430.png" alt="Beauty" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-440.png" alt="Massage" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-450.png" alt="Treatment" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-460.png" alt="Eye care" />
        </div>
        <div class="slide1">
          <img src="<?= base_url('uploads/')?>images/rectangle-470.png" alt="Massage therapy" />
        </div>
      </div>
    </div>

    <script>
      const slider = document.querySelector(".slider");
      let isDown = false;
      let startX;
      let scrollLeft;

      slider.addEventListener("mousedown", (e) => {
        isDown = true;
        slider.classList.add("active");
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
      });

      slider.addEventListener("mouseleave", () => {
        isDown = false;
        slider.classList.remove("active");
      });

      slider.addEventListener("mouseup", () => {
        isDown = false;
        slider.classList.remove("active");
      });

      slider.addEventListener("mousemove", (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 2;
        slider.scrollLeft = scrollLeft - walk;
      });
    </script>

    <br /><br /><br />
