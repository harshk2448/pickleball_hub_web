<?php
require('includes/essentials.php');
require('includes/db_config.php');
adminLogin();
session_regenerate_id(true);

// Check if court ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_courts.php");
    exit;
}

$court_id = intval($_GET['id']);

// Fetch court data
$res = mysqli_query($conn, "SELECT * FROM courts WHERE id=$court_id");
if (mysqli_num_rows($res) == 0) {
    echo "<script>alert('Court not found'); window.location='manage_courts.php';</script>";
    exit;
}
$court = mysqli_fetch_assoc($res);

// Handle form submission
if (isset($_POST['updateCourt'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $price = (float)$_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $imageName = $court['image']; // Keep existing image by default

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/courts/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $newImageName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $newImageName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            // Delete old image if exists
            if (!empty($court['image']) && file_exists($targetDir . $court['image'])) {
                unlink($targetDir . $court['image']);
            }
            $imageName = $newImageName;
        } else {
            echo "<script>alert('Image upload failed!');</script>";
        }
    }

    // Update court
    $query = "UPDATE courts SET name='$name', location='$location', price='$price', description='$description', image='$imageName' WHERE id=$court_id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Court updated successfully!'); window.location='manage_courts.php';</script>";
    } else {
        echo "<script>alert('Error updating court');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Court</title>
    <?php require('includes/links.php'); ?>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .court-img {
            width: 120px;
            height: auto;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <?php require('includes/admin_navbar.php'); ?>
    <?php require('includes/admin_sidebar.php'); ?>

    <div class="col-md-9 col-lg-10 content">
        <h3 class="mb-4">Edit Court 🏟️</h3>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-light">✏️ Update Court</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Court Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($court['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($court['location']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control" step="0.01" value="<?= htmlspecialchars($court['price']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($court['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Court Image</label>
                        <?php if (!empty($court['image']) && file_exists("uploads/courts/" . $court['image'])) { ?>
                            <div class="mb-2">
                                <img src="uploads/courts/<?= $court['image'] ?>" class="court-img" alt="Current Image">
                            </div>
                        <?php } ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    <button type="submit" name="updateCourt" class="btn btn-success">Update Court</button>
                    <a href="manage_courts.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <?php require('includes/scripts.php'); ?>
</body>

</html>