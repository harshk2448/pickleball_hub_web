<?php
require('admin/includes/db_config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pickleball Court Booking</title>
  <?php require('includes/links.php'); ?>
  <style>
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

    .btn-more-courts {
      background-color: #198754;
      color: white;
      transition: background-color 0.3s ease;
    }

    .btn-more-courts:hover {
      background-color: #145c32;
      color: white;
    }

    .btn:hover {
      background-color: #145c32;
      color: white;
    }
  </style>
</head>

<body>
  <?php require('includes/header.php'); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">OUR COURTS</h2>
    <div class="h-line bg-dark"></div>
  </div>

  <!-- Filters -->
  <section class="py-4 bg-white border-bottom mt-3">
    <div class="container">
      <h4 class="mb-3 fw-bold h-font">Filter Courts</h4>
      <div class="row g-3 align-items-center">
        <div class="col-md-2">
          <input type="text" id="searchLocation" class="form-control" placeholder="Search by location">
        </div>
        <div class="col-md-2">
          <select id="priceFilter" class="form-select">
            <option value="">All Prices</option>
            <option value="20">Up to ₹450/hour</option>
            <option value="25">Up to ₹550/hour</option>
            <option value="30">Up to ₹650/hour</option>
          </select>
        </div>
        <div class="col-md-2">
          <select id="typeFilter" class="form-select">
            <option value="">All Types</option>
            <option value="Indoor">Indoor</option>
            <option value="Outdoor">Outdoor</option>
          </select>
        </div>
        <div class="col-md-3">
          <input type="date" id="dateFilter" class="form-control">
        </div>
        <div class="col-md-2">
          <select id="sortFilter" class="form-select">
            <option value="">Sort By</option>
            <option value="low">Price: Low to High</option>
            <option value="high">Price: High to Low</option>
          </select>
        </div>
        <div class="col-md-1">
          <button class="btn btn-outline-secondary btn-sm w-100" id="resetFilters">Reset</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Courts Section -->
  <section class="courts bg-light">
    <div class="container">
      <div class="row g-4">
        <?php
        $sql = "SELECT id, name, location, price, image FROM courts ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
          while ($court = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm court-card">
                <img src="admin/uploads/courts/<?= htmlspecialchars($court['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($court['name']) ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($court['name']) ?></h5>
                  <p class="text-muted"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($court['location']) ?></p>
                  <span class="text-success fw-bold">₹<?= htmlspecialchars($court['price']) ?>/hour</span>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                  <a href="court_details.php?id=<?= $court['id'] ?>" class="btn btn-outline-success btn-sm">Book Now</a>
                  <a href="court_details.php?id=<?= $court['id'] ?>" class="btn btn-outline-success btn-sm">More Details</a>
                </div>
              </div>
            </div>
        <?php
          }
        } else {
          echo '<p class="text-center">No courts available right now.</p>';
        }
        ?>
      </div>
    </div>

    <div class="col-lg-12 text-center mt-5">
      <a href="#" class="btn btn-sm btn-success rounded fw-bold shadow-none btn-more-courts">Load More Courts</a>
    </div>
  </section>

  <?php require('includes/footer.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
