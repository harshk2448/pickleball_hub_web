<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pickleball Hub --ABOUT</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <?php require('includes/links.php'); ?>


</head>
<style>
  .highlight-border {
    border: 4px solid black;
    border-radius: 15px;
    overflow: hidden;
  }

  .highlight-border:hover {
    border: 4px solid var(--green) !important;
  }

  .custom-btn {
    background-color: var(--green);
    border: none;
    color: white;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 10px;
  }

  .custom-btn:hover {
    background-color: var(--green_hover);
  }

  .stats-box {
    background-color: #f8f9fa;
    border-radius: 15px;
    padding: 40px 20px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s;
  }

  .stats-box:hover {
    transform: translateY(-5px);
  }

  .stats-icon {
    font-size: 2.5rem;
    color: #28a745;
    margin-bottom: 10px;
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

  .stats-number {
    font-size: 2rem;
    font-weight: bold;
    color: #212529;
  }

  .stats-label {
    font-size: 1rem;
    color: #6c757d;
  }

  .team-card {
    border-radius: 15px;
    padding: 30px 20px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
    text-align: center;
    background-color: #fff;
    transition: transform 0.3s ease;
  }

  .team-card:hover {
    transform: translateY(-5px);
  }

  .team-card img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 15px;
  }

  .team-name {
    font-size: 1.25rem;
    font-weight: bold;
  }

  .team-role {
    color: var(--green);
    font-weight: 600;
    margin-bottom: 10px;
  }

  .team-desc {
    color: #6c757d;
  }
</style>


<body>

  <!-- Header -->
  <?php
  require('includes/header.php')
  ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">ABOUT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      We are on Mission to simplify the way people play pickleball by providing a seamless online court booking experience while promoting health, wellness, and community spirit.
    </p>
  </div>

  <div class="container py-5">
    <div class="row align-items-center justify-content-between">
      <div class="col-md-5 col-lg-6 mb-4 mb-md-0 order-lg-1 order-md-1 order-2">
        <h2 class="fw-bold h-font mb-4">OUR STORY</h2>
        <p class="text-muted">
          Pickleball Hub was founded with one simple goal – to bring the joy of pickleball to everyone.
          We noticed how challenging it was to find and book quality pickleball courts, and we knew there had to be a better way.
        </p>
        <p class="text-muted">
          That’s why we built a platform where players can easily discover nearby courts, organizers can list their spaces, and the community can come together to enjoy the game.
        </p>
        <p class="text-muted">
          From casual matches to tournaments, Pickleball Hub is your home for everything pickleball.
        </p>
        <a href="court.php" class="btn btn-sm btn-success  rounded fw-bold shadow-none btn-more-courts">Explore Courts</a>
      </div>

      <div class="col-md-5 col-md-6 order-lg-2 order-md-2 order-1">
        <div class="highlight-border shadow border-4 border-dark ">
          <img src="/pickleball_hub/images/pickleball_about.jpg" alt="Pickleball" class="img-fluid">
        </div>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <h2 class="text-center fw-bold mb-5 h-font">🏅 Our Impact in Numbers</h2>
    <div class="row g-4 justify-content-center">
      <!-- Stat 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="stats-box">
          <div class="icon-bg bg-green ">
            <i class="bi bi-geo-alt-fill feature-icon "></i>
          </div>
          <div class="stats-number mt-3">20+</div>
          <div class="stats-label">Verified Courts</div>
        </div>
      </div>

      <!-- Stat 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="stats-box">
          <div class="icon-bg bg-green">
            <i class="bi bi-calendar-check-fill feature-icon"></i>
          </div>
          <div class="stats-number mt-3">100+</div>
          <div class="stats-label">Bookings Completed</div>
        </div>
      </div>

      <!-- Stat 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="stats-box">
          <div class="icon-bg bg-green">
            <i class="bi bi-people-fill feature-icon"></i>
          </div>
          <div class="stats-number mt-3">500+</div>
          <div class="stats-label">Active Players</div>
        </div>
      </div>

      <!-- Stat 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="stats-box">
          <div class="icon-bg bg-green ">
            <i class="bi bi-globe2 feature-icon"></i>
          </div>
          <div class="stats-number mt-3">10+</div>
          <div class="stats-label">Cities Served</div>
        </div>
      </div>
    </div>
  </div>

  <div class="container py-5">
    <h2 class="text-center fw-bold mb-5 h-font">Meet Our Team</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="team-card">
          <img src="/pickleball_hub/images/team/vicky.jpeg" alt="Viraj Khalasi">
          <div class="team-name">Viraj Khalasi</div>
          <div class="team-role">Founder & CEO</div>
          <div class="team-desc">Former player turned entrepreneur, passionate about connecting pickleball lovers with quality courts.</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="team-card">
          <img src="/pickleball_hub/images/team/shiv.jpeg" alt="Shiv Khalasi">
          <div class="team-name">Shiv Khalasi</div>
          <div class="team-role">Head of Operations</div>
          <div class="team-desc">Operations expert with 10+ years of experience in managing sports venues and memberships.</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="team-card">
          <img src="/pickleball_hub/images/team/harsh.jpeg" alt="Harsh Khalasi">
          <div class="team-name">Harsh Khalasi</div>
          <div class="team-role">Lead Developer</div>
          <div class="team-desc">Tech enthusiast building the platform that brings players and pickleball courts together.</div>
        </div>
      </div>
    </div>
  </div>


  <!-- Footer -->
  <?php
  require('includes/footer.php')
  ?>
</body>

</html>