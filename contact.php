<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pickleball Hub — Contact</title>
  <?php require('includes/links.php'); ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .btn {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }

    .green {
      background-color: #00b76f;
      color: white;
    }

    .btn.green:hover {
      background-color: #16a34a;
      color: #ffffff;
      transform: scale(1.05);
    }

    .contact-section {
      position: relative;
      background: url('/pickleball_hub/images/courts/contactbg.jpg') center/cover no-repeat;
      background-attachment: fixed;
    }

    .contact-section .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 50, 0, 0.6);
      z-index: 1;
    }

    .contact-section .container,
    .contact-section .my-5 {
      z-index: 2;
      position: relative;
    }

    .info-card {
      display: flex;
      align-items: center;
      background: rgba(255, 255, 255, 0.1);
      padding: 15px;
      margin-bottom: 15px;
      border-radius: 8px;
    }

    .info-icon {
      font-size: 24px;
      background: linear-gradient(45deg, #00c853, #b2ff59);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-right: 15px;
    }


    .form-control {
      border-radius: 10px;
      padding: 10px;
    }

    .h-line {
      width: 80px;
      height: 3px;
      margin: 0 auto;
    }
  </style>
</head>

<body class="bg-light">

  <!-- Header -->
  <?php require('includes/header.php'); ?>

  <!-- Title Section -->
  <!-- Contact Section -->
  <section class="contact-section text-white position-relative">
    <div class="overlay"></div>

    <div class="container py-5 position-relative">
      <!-- Heading -->
      <div class="text-center mb-5">
        <h2 class="fw-bold h-font">CONTACT US</h2>
        <div class="h-line bg-light mx-auto"></div>
        <p class="mt-3">
          Have questions about booking courts or want to know about rules of pickleball?
          <br>We'd love to hear from you. Send us a message and we'll respond as soon as possible.
        </p>
      </div>

      <div class="row g-4">
        <!-- Left Column - Contact Form -->
        <div class="col-lg-8">
          <div class="bg-white rounded shadow p-4 text-dark">
            <h5 class="fw-bold mb-4 h-font text-center fs-20">Send us a message</h5>
            <form>
              <div class="row g-3">
                <div class="col-12">
                  <label class="form-label fw-semibold">First Name</label>
                  <input type="text" class="form-control shadow-none" placeholder="Your Username">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Email</label>
                  <input type="email" class="form-control shadow-none" placeholder="Your Email">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Phone</label>
                  <input type="tel" class="form-control shadow-none" placeholder="Your Phone number">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Subject</label>
                  <input type="text" class="form-control shadow-none" placeholder="What can we help you with?">
                </div>
                <div class="col-12">
                  <label class="form-label fw-semibold">Message</label>
                  <textarea class="form-control shadow-none" rows="5" style="resize: none;" placeholder="Tell us about your requirement, questions, or how we can help..."></textarea>
                </div>
                <div class="col-12">
                  <button class="btn green mt-3">Send your inquiry now</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Right Column - Info Cards -->
        <div class="col-lg-4">
          <div class="info-card shadow">
            <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
            <div>
              <h6 class="fw-bold">Our Office</h6>
              <p class="mb-0">123 Bharthana<br>Surat, Gujarat</p>
            </div>
          </div>

          <div class="info-card shadow">
            <div class="info-icon"><i class="bi bi-telephone"></i></div>
            <div>
              <h6 class="fw-bold">Phone</h6>
              <p class="mb-0">+91 9191919191<br>Mon–Fri: 10 AM – 10 PM CST</p>
            </div>
          </div>

          <div class="info-card shadow">
            <div class="info-icon"><i class="bi bi-envelope"></i></div>
            <div>
              <h6 class="fw-bold">Email</h6>
              <p class="mb-0">info@pickleballhub.com<br>support@pickleballhub.com</p>
            </div>
          </div>

          <div class="info-card shadow">
            <div class="info-icon"><i class="bi bi-clock"></i></div>
            <div>
              <h6 class="fw-bold">Business Hours</h6>
              <p class="mb-0">Mon–Fri: 10 AM – 10 PM<br>Sat–Sun: 7 AM – 11 PM</p>
            </div>
          </div>

          <div class="info-card shadow">
            <div class="info-icon"><i class="bi bi-headset"></i></div>
            <div>
              <h6 class="fw-bold">Customer Support</h6>
              <p class="mb-0">Live Chat & FAQs<br>24/7 Assistance</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container mt-5">
    <div class="row">
      <div class="col-lg-6 col-md-4">
        <div class="bg-white p-4 rounded mb-4">
          <h1 class="h-font fw-bold mt-3 fs-20">Location Info</h1>
          <p class="me-2">Find us at pickleball Hub,where you can
            <br>pickled and enjoy the game with friends and family.
          </p>
          <h5 class="mt-3 fw-bold ">Address</h5>
          <a href="https://maps.app.goo.gl/aP48gPjkkAS536bh8" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
            <i class="bi bi-geo-alt-fill me-1"></i>Bharthana ,Surat, Gujarat 395007
          </a>
          <h5 class="mt-3 fw-bold ">Hours</h5>
          <P>Mon–Fri: 10 AM – 10 PM <br>
            Sat–Sun: 7 AM – 11 PM
          </P>
        </div>
        <div class="bg-white p-4 rounded mb-4">
          <h5 class="h-font fw-bold mt-3 ">Follow us</h5>
          <a href="#" class="d-inline-bolck mb-4 mt-2">
            <span class="badge bg-light text-dark fs-6 p-2">
              <i class="bi bi-instagram me-1"></i>Instagram</span>
          </a>
          <br>
          <a href="#" class="d-inline-bolck mb-4">
            <span class="badge bg-light text-dark fs-6 p-2">
              <i class="bi bi-facebook me-1"></i>Facebook</span>
          </a>
          <br>
          <a href="#" class="d-inline-bolck mb-4">
            <span class="badge bg-light text-dark fs-6 p-2">
              <i class="bi bi-twitter me-1"></i>Twitter</span>
          </a>
        </div>
      </div>
      <div class="col-lg-6 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
        <iframe class="w-100  h-100 rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d238133.51923779733!2d72.51042831010966!3d21.1589144526934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04e59411d1563%3A0xfe4558290938b042!2sSurat%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1754838105332!5m2!1sen!2sin" loading="lazy"></iframe>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <?php require('includes/footer.php'); ?>

</body>

</html>