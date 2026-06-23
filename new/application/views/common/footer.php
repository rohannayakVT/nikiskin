<style>
     .coontainer {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px 20px;
      }

      /* Header Styles */
      .headerr {
        padding: 20px 0;
      }

      .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .logo {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .logo img {
        width: 50px;
        height: 50px;
      }

      .logo-text {
        color: #ff6b6b;
      }

      .hero-text {
        max-width: 600px;
        line-height: 1.6;
      }

      .schedule-btn {
        background-color: #ff7f63;
        color: white;
        padding: 12px 24px;
        /* border-radius: 8px; */
        border-radius: 0px 20px;
        text-decoration: none;
        transition: background-color 0.3s;
      }

      .schedule-btn:hover {
        background-color: #ff6b4d;
      }

      /* Footer Sections */
      .footer-content {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        padding: 60px 0;
      }

      .footer-section h3 {
        font-size: 20px;
        margin-bottom: 20px;
      }

      .footer-section ul {
        list-style: none;
      }

      .footer-section ul li {
        margin-bottom: 12px;
      }

      .footer-section ul li a {
        color: white;
        text-decoration: none;
        transition: color 0.3s;
      }

      .footer-section ul li a:hover {
        color: #ff7f63;
      }

      .social-links a {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
        color: white;
        text-decoration: none;
      }

      .contact-info {
        display: flex;
        flex-direction: column;
        gap: 12px;
      }

      .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding: 20px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .footer-bottom a {
        color: white;
        text-decoration: none;
      }

      /* Responsive Design */
      @media (max-width: 768px) {
        .header-content {
          flex-direction: column;
          text-align: center;
          gap: 20px;
        }

        .footer-content {
          grid-template-columns: 1fr 1fr;
        }
      }

      @media (max-width: 480px) {
        .footer-content {
          grid-template-columns: 1fr;
        }

        .footer-bottom {
          flex-direction: column;
          gap: 10px;
          text-align: center;
        }
      }
      </style>
          <div
      class="footer-section"
      style="background: linear-gradient(45deg, #4a2828, #3a1f1f); color: white"
    >
      <headerr>
        <div class="coontainer">
          <div class="header-content">
            <div class="logo">
              <img
                src="<?= base_url('uploads/')?>images/logo-nikis-skin-care-clinic-11.png"
                alt="Skin Care Logo"
              />
              <span class="logo-text"> Niki skincare</span>
            </div>
            <div class="hero-text">
              <p>
                We like to think that we are an extraordinary practice that is
                all about you - your potential, your comfort, your health, and
                your individuality. You are important to us and we strive to
                help you in every and any way that we can.
              </p>
            </div>
            <a href="<?= base_url('home/')?>appointment" class="schedule-btn">
              <i class="fa-solid fa-phone"></i> Schedule appointment</a
            >
          </div>
        </div>
      </headerr>

      <footer>
        <div class="coontainer">
          <div class="footer-content">
            <div class="footer-section">
              <h3>Pages</h3>
              <ul>
                <li>
                  <a href="<?= base_url('home/')?>index">
                    <i class="fa-solid fa-house"></i> Home</a
                  >
                </li>
                <li>
                  <a href="<?= base_url('home/')?>about">
                    <i class="fa-solid fa-address-card"></i> About us</a
                  >
                </li>
                <li>
                  <a href="<?= base_url('home/')?>service">
                    <i class="fa-solid fa-comment"></i> Feedback</a
                  >
                </li>
                <li>
                  <a href="<?= base_url('home/')?>contact">
                    <i class="fa-sharp fa-solid fa-address-card"></i> Contact</a
                  >
                </li>
              </ul>
            </div>
            <div class="footer-section">
              <h3>Services</h3>
              <ul>
                <li><a href="#">Custom facials</a></li>
                <li><a href="#">Anti-aging treatments</a></li>
                <li><a href="#">Acne solutions</a></li>
                <li><a href="#">Hydration therapy</a></li>
                <li><a href="#">Skin resurfacing</a></li>
                <li><a href="#">Specialty treatments</a></li>
              </ul>
            </div>
            <div class="footer-section">
              <h3>Social</h3>
              <div class="social-links">
                <a href="#"
                  ><i class="fa-brands fa-instagram"></i
                  ><span>Instagram</span></a
                >
                <a href="#"
                  ><i class="fa-brands fa-facebook"></i><span>Facebook</span></a
                >
                <a href="#"
                  ><i class="fa-brands fa-twitter"></i><span>Twitter</span></a
                >
              </div>
            </div>
            <div class="footer-section">
              <h3>Contact us</h3>
              <div class="contact-info">
                <!-- <a href="tel:+919876543210">+91 9876543210</a> -->
                <a> <i class="fa-solid fa-phone"></i> +91 074400 11800</a>
                <!-- <a href="mailto:info@example.com">info@example.com</a> -->
                <a>
                  <i class="fa-sharp fa-regular fa-envelope"></i>
                  info@example.com</a
                >
                <p>
                  <i class="fa-solid fa-location-dot"></i> Pahala and acharya
                  vihar, BBSR
                </p>
              </div>
            </div>
          </div>
          <div class="footer-bottom">
            <p>Copyright ©2025 Niki Skin Care. All Rights Reserved

</p>
            <div>
              <a href="#">Terms & Conditions</a>
              <span style="margin: 0 10px">|</span>
              <a href="#">Privacy Policy</a>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </body>
</html>
