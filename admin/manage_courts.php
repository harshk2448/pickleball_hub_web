<?php
require('includes/essentials.php');
require('includes/db_config.php');
adminLogin();
session_regenerate_id(true);

// ADD COURT
if (isset($_POST['addCourt'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $price = (float)$_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // Handle Image Upload
    $imageName = "";
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/courts/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $imageName = "";
            echo "<script>alert('Image upload failed!');</script>";
        }
    }

    $query = "INSERT INTO courts (name, location, price, description, image) 
              VALUES ('$name', '$location', '$price', '$description', '$imageName')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Court added successfully!'); window.location='manage_courts.php';</script>";
    } else {
        echo "<script>alert('Error adding court');</script>";
    }
}

// DELETE COURT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Delete image file if exists
    $res = mysqli_query($conn, "SELECT image FROM courts WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if (!empty($row['image']) && file_exists("uploads/courts/" . $row['image'])) {
            unlink("uploads/courts/" . $row['image']);
        }
    }

    mysqli_query($conn, "DELETE FROM courts WHERE id = $id");
    echo "<script>alert('Court deleted successfully!'); window.location='manage_courts.php';</script>";
}

// FETCH COURTS
$courts = mysqli_query($conn, "SELECT * FROM courts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courts</title>
    <?php require('includes/links.php'); ?> <!-- Bootstrap + CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .court-img {
            width: 100px;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <?php require('includes/admin_navbar.php'); ?>
    <?php require('includes/admin_sidebar.php'); ?>

    <!-- Main Content -->
    <div class="col-md-9 col-lg-10 content">

        <h3 class="mb-4">Manage Courts 🏟️</h3>

        <!-- Add Court Form -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-light">➕ Add New Court</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Court Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Court Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" name="addCourt" class="btn btn-dark">Add Court</button>
                </form>
            </div>
        </div>

        <!-- Courts Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-light">📋 All Courts</div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Court Name</th>
                            <th>Location</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($courts) > 0) {
                            while ($row = mysqli_fetch_assoc($courts)) { ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td>
                                        <?php if (!empty($row['image']) && file_exists("uploads/courts/" . $row['image'])) { ?>
                                            <img src="uploads/courts/<?= $row['image'] ?>" class="court-img">
                                        <?php } else { ?>
                                            <span class="text-muted">No image</span>
                                        <?php } ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['location']) ?></td>
                                    <td>₹<?= number_format($row['price'], 2) ?></td>
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td>
                                        <a href="edit_court.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="manage_courts.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this court?');">Delete</a>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="7" class="text-center">No courts found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <?php require('includes/scripts.php'); ?> 
</body>

</html>
