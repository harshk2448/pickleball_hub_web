<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>

<?php
require('admin/includes/db_config.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pickleball Hub --Home</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <?php require('includes/links.php'); ?>

  <style>
    .custom-navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #ffffff;
      height: 100px;
      padding: 0 30px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.08);
    }

    .logo img {
      height: 200px;
      width: auto;
      object-fit: contain;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
      margin: 0;
    }

    .nav-links li a {
      text-decoration: none;
      color: #1f2937;
      font-weight: 500;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    .nav-links li a:hover {
      color: #22C55E;
    }

    @media (max-width: 768px) {
      .custom-navbar {
        flex-direction: column;
        height: auto;
        padding: 20px;
        align-items: flex-start;
      }

      .nav-links {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }
    }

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


    .hero {
      background: linear-gradient(to bottom, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
        url("/pickleball_hub/images/header3.jpg") no-repeat center center/cover;
      color: white;
      padding: 100px 0;
    }

    .hero h1 span {
      color: #22C55E;
    }

    .btn-green {
      background-color: #22C55E;
      color: white;
      font-weight: 600;
      padding: 10px 24px;
      border-radius: 8px;
      text-decoration: none;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-green:hover {
      background-color: #16a34a;
      color: white;
    }

    .hero p {
      font-size: 1.1rem;
      margin-top: 10px;
    }

    .hero .meta {
      font-size: 0.9rem;
      margin-top: 15px;
      color: #d1d5db;
    }

    .courts {
      padding: 60px 0;
    }

    .court-card {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s;

    }

    .court-card:hover {
      transform: translateY(-5px);
    }

    .court-card img {
      height: 200px;
      object-fit: cover;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
    }

    .card {
      border-radius: 10px;
      overflow: hidden;
    }

    .card-footer {
      background-color: #fff;
    }

    .unavailable {
      opacity: 0.6;
    }

    h2 {
      font-weight: 700;
      margin-bottom: 10px;
    }

    .card-title {
      font-weight: 600;
    }

    .price-book span {
      font-weight: bold;
    }

    .list-unstyled {
      border: none;
      direction: none;
    }

    .btn-more-courts {
      background-color: #198754;
      color: white;
      transition: background-color 0.3s ease;
    }

    .btn-more-courts:hover {
      background-color: #145c32;
      /* Darker green */
      color: white;
    }

    .feature-box {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: transform 0.3s;
    }

    .feature-box:hover {
      transform: translateY(-5px);
    }

    .icon-bg {
      width: 60px;
      height: 60px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
    }

    .feature-icon {
      font-size: 1.8rem;
      color: white;
    }


    .bg-green {
      background-color: #28a745;
    }
  </style>
</head>

<body>
  <?php
  require('includes/header.php')
  ?>

  <section class="hero">
    <div class="container">
      <div class="row">
        <div class="col-md-6 text-start">
          <h1 class="display-5 fw-bold">Book Premium <span>Pickle Ball</span> Courts</h1>
          <p>Reserve your court in seconds. Play on professionally maintained courts with flexible booking options.
          </p>
          <a class="btn btn-green me-3" href="court.php">Book a Court</a>
          <div class="meta">Open 10 AM – 10 PM | Multiple Locations</div>
        </div>
      </div>
    </div>
  </section>

  <!--Our Courts-->
  <!--Our Courts-->
  <section class="courts bg-light">
    <div class="container my-5">
      <h2 class="text-center mb-4">OUR COURTS</h2>
      <div class="row g-4">
        <?php
        // Fetch only 3 courts for homepage
        $courts = mysqli_query($conn, "SELECT id, name, location, price, image FROM courts ORDER BY id DESC LIMIT 3");

        if (mysqli_num_rows($courts) > 0) {
          while ($row = mysqli_fetch_assoc($courts)) { ?>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm court-card">
                <?php if (!empty($row['image']) && file_exists("admin/uploads/courts/" . $row['image'])) { ?>
                  <img src="admin/uploads/courts/<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
                <?php } else { ?>
                  <img src="images/no_image.png" class="card-img-top" alt="No Image">
                <?php } ?>
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                  <p class="text-muted"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($row['location']) ?></p>
                  <span class="text-success fw-bold">₹<?= number_format($row['price'], 2) ?>/hour</span>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <a href="court_details.php?id=<?= $row['id'] ?>" class="btn btn-outline-success btn-sm">Book Now</a>
                  <a href="court_details.php?id=<?= $row['id'] ?>" class="btn btn-outline-success btn-sm">More Details</a>
                </div>
              </div>
            </div>
        <?php }
        } else {
          echo "<p class='text-center text-muted'>No courts available yet</p>";
        } ?>
      </div>

      <div class="col-lg-12 text-center mt-5">
        <a href="court.php" class="btn btn-sm btn-success rounded fw-bold shadow-none btn-more-courts"> More Courts >>></a>
      </div>
    </div>
  </section>

  <!--Our Membership-->
  <section class="py-5 text-center">
    <div class="container">
      <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">MEMBERSHIP</h2>
      <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-md-4">
          <div class="card h-100 shadow d-flex px-lg-0 px-md-0 px-5 flex-column">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"> ₹50 <small class="text-muted">per hour</small></h5>
              <p class="text-muted">Perfect for occasional players</p>
              <ul class="list-unstyled">
                <li>&#10003; Pay as you play</li>
                <li>&#10003; All court access</li>
                <li>&#10003; Equipment rental available</li>
                <li>&#10003; No commitment</li>
              </ul>
              <div class="mt-auto">
                <a href="#" class="btn btn-success w-100">Choose Plan</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
          <div class="card h-100 shadow px-lg-0 px-md-0 px-5 flex-column">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"> ₹199 <small class="text-muted">per month</small></h5>
              <p class="text-muted">Best value for regular players</p>
              <ul class="list-unstyled">
                <li>&#10003; Unlimited court access</li>
                <li>&#10003; Priority booking</li>
                <li>&#10003; Free equipment rental</li>
                <li>&#10003; Guest passes included</li>
                <li>&#10003; Coaching discounts</li>
              </ul>
              <div class="mt-auto">
                <a href="#" class="btn btn-success w-100">Choose Plan</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
          <div class="card h-100 shadow d-flex px-lg-0 px-md-0 px-5 flex-column">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"> ₹1999 <small class="text-muted">per year</small></h5>
              <p class="text-muted">Ultimate savings for enthusiasts</p>
              <ul class="list-unstyled">
                <li>&#10003; All monthly benefits</li>
                <li>&#10003; Tournament entry discounts</li>
                <li>&#10003; Personal locker</li>
                <li>&#10003; VIP court access</li>
                <li>&#10003; Free coaching sessions</li>
                <li>&#10003; Family member discounts</li>
              </ul>
              <div class="mt-auto">
                <a href="#" class="btn btn-success w-100">Choose Plan</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!--Our Facilities-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>
  <div class="container">
    <diV class="row justify-content-evenly px-lg-0 px-md-0 px-5">
      <div class="col-lg-2 col-md-2 text-center bg-white rounded feature-box shadow py-4 my-3">
        <div class="icon-bg bg-green">
          <i class="bi bi-stopwatch feature-icon"></i>
        </div>
        <h5 class="mt-3 fw-bold">Flexible Hours</h5>
        <p>Open 10 PM to 10 PM,<br>
          7 days a week</p>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded feature-box shadow py-4 my-3">
        <div class="icon-bg bg-green">
          <i class="bi bi-person feature-icon"></i>
        </div>
        <h5 class="mt-3 fw-bold">Group Discount</h5>
        <p>Special rates for groups of 8 or more</p>
      </div>
      <div class="col-lg-2 col-md-2 text-center bg-white rounded feature-box shadow py-4 my-3">
        <div class="icon-bg bg-green">
          <i class="bi bi-star feature-icon"></i>
        </div>
        <h5 class="mt-3 fw-bold">Premium Experience</h5>
        <p>Professional courts with top-tier amenities</p>
      </div>
    </diV>
  </div>

  <!--TESTIMONIALS-->
  <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font"> TESTIMONIALS</h2>
  <h3 class="mt-2 pt-4 mb-4 text-center fw-bold text-success">Trusted by many users In India</h3>
  <div class="container">
    <div class="swiper Swiper-testimoninals">
      <div class="swiper-wrapper mb-5">

        <div class="swiper-slide bg-white p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="/pickleball_hub/images/persons/chiku.png" class="img-fluid rounded-circle me-3"
              style="width: 80px; height: 80px; object-fit: cover;">
            <h6 class="m-0 fw-bold">Virat Kohli</h6>
          </div>
          <p>
            I’m new to pickleball, but thanks to this website
            I found a court near me and even joined a local group.
            Now I play every weekend!
          </p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
          </div>
        </div>

        <div class="swiper-slide bg-white p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="/pickleball_hub/images/persons/Rohit.png" class="img-fluid rounded-circle me-3"
              style="width: 80px; height: 80px; object-fit: cover;">
            <h6 class="m-0 fw-bold">Rohit Sharma</h6>
          </div>
          <p>
            Booking a court used to be such a hassle, but Pickleball Hub makes it super easy.
            I can check court availability, prices, and even see pictures before I book. Love it!
          </p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
          </div>
        </div>

        <div class="swiper-slide bg-white p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="/pickleball_hub/images/persons/Hp.png" class="img-fluid rounded-circle me-3"
              style="width: 80px; height: 80px; object-fit: cover;">
            <h6 class="m-0 fw-bold">Hardik Pandya</h6>
          </div>
          <p>
            Super helpful during our weekend tournaments. We booked, managed teams, and got updates — all through
            Pickleball Hub.
          </p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            
          </div>
        </div>

        <div class="swiper-slide bg-white p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="/pickleball_hub/images/persons/kl.png" class="img-fluid rounded-circle me-3"
              style="width: 80px; height: 80px; object-fit: cover;">
            <h6 class="m-0 fw-bold">KL Rahul</h6>
          </div>
          <p>
            Pickleball Hub has seriously improved how we organize our club games.
            It saves us so much time and confusion.
          </p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <!-- Footer -->
  <?php
  require('includes/footer.php')
  ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script>
    var swiper = new Swiper(".Swiper-testimoninals", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      slidesPerView: "3",
      loop: true,
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      breakpoints: {
        320: {
          slidesPerView: 1,
        },
        640: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
      }
    });
  </script>
</body>

</html>