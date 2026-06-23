<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Niki Skin Care</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
<!--<link rel="icon" type="<?= base_url('uploads/')?>images/favicon.png" href="favicon.png">-->
    <link href="<?= base_url('uploads/')?>images/favicon.png" rel="shortcut icon" type="image/png">


    <style>
      /*---------------------------------------nav bar---------------------------------------------------*/
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
      }

      .header {
        background-color: #fcf3ee;
        padding: 15px 40px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
      }

      .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .logo-container {
        display: flex;
        align-items: center;
        gap: 10px;
      }

      .logo {
        width: 50px;
        height: auto;
      }

      .brand-text {
        color: #333;
        font-size: 1.2rem;
      }

      .nav-links {
        display: flex;
        gap: 30px;
        list-style: none;
      }

      .nav-links a {
        text-decoration: none;
        color: #666;
        font-weight: 500;
        transition: color 0.3s ease;
      }

      .nav-links a:hover {
        color: #333;
      }

      .contact-number {
        display: flex;
        align-items: center;
        gap: 5px;
        color: #333;
        font-weight: bold;
      }

      .phone-icon {
        width: 20px;
        height: 20px;
      }

      .mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
      }

      @media (max-width: 768px) {
        .header {
          padding: 15px 20px;
        }

        .mobile-menu-btn {
          display: block;
        }

        .nav-links {
          display: none;
          position: absolute;
          top: 100%;
          left: 0;
          width: 100%;
          background-color: #fff;
          flex-direction: column;
          padding: 20px;
          box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav-links.active {
          display: flex;
        }

        .nav-links a {
          padding: 10px 0;
          display: block;
        }

        .contact-number {
          display: none;
        }

        .brand-text {
          font-size: 1rem;
        }

        .logo {
          width: 40px;
        }
      }
      </style>
          <header class="header">
      <nav class="nav-container">
        <div class="logo-container">
            <a href="<?= base_url('home/')?>index">
          <img
            src="<?= base_url('uploads/')?>images/logo-nikis-skin-care-clinic-11.png"
            alt="N5C Skin Care Logo"
            class="logo"
          /></a>
          <span class="brand-text">| Niki skin care</span>
        </div>

        <button class="mobile-menu-btn">☰</button>

        <ul class="nav-links">
          <li><a href="<?= base_url('home/')?>index">Home</a></li>
          <li><a href="<?= base_url('home/')?>about">AboutUs</a></li>
          <li><a href="<?= base_url('home/')?>service">Services</a></li>
          <li><a href="<?= base_url('home/')?>appointment">Appointment</a></li>
          <li><a href="<?= base_url('home/')?>contact">ContactUs</a></li>
        </ul>

        <div class="contact-number">
          <!-- <img src="phone-icon.png" alt="Phone" class="phone-icon"> -->
          <i class="fa-solid fa-phone"></i>
          <span>+91 074400 11800</span>
        </div>
      </nav>
    </header>

    <script>
      const mobileMenuBtn = document.querySelector(".mobile-menu-btn");
      const navLinks = document.querySelector(".nav-links");

      mobileMenuBtn.addEventListener("click", () => {
        navLinks.classList.toggle("active");
      });
    </script>