<?php
require('includes/db_confiq.php'); // make sure this defines $conn = new mysqli(...);

session_start();

// Initialize errors
$errors = [
    'username' => '',
    'email' => '',
    'password' => '',
    'confirmPassword' => '',
    'loginError' => ''
];

// Default active form
$activeForm = 'login-form';

// Handle Register Form
if (isset($_POST['register'])) {
    $activeForm = 'register-form'; 
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validation
    if (empty($username)) {
        $errors['username'] = "Username is required.";
    } elseif (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
        $errors['username'] = "Username can only contain letters and numbers.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/", $password)) {
        $errors['password'] = "Password must have uppercase, lowercase, number, special char, and 8+ chars.";
    }

    if (empty($confirmPassword)) {
        $errors['confirmPassword'] = "Please confirm your password.";
    } elseif ($confirmPassword !== $password) {
        $errors['confirmPassword'] = "Passwords do not match.";
    }

    // If no errors → insert into DB
    if (!array_filter($errors)) {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors['email'] = "Email already registered.";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashedPassword);

            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>Registration successful! Please login.</div>";
                $activeForm = 'login-form'; // switch to login form
            } else {
                echo "<div class='alert alert-danger'>Something went wrong. Try again.</div>";
            }
        }
        $stmt->close();
    }
}

// Handle Login Form
if (isset($_POST['login'])) {
    $activeForm = 'login-form'; 
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    // If no validation errors
    if (empty($errors['email']) && empty($errors['password'])) {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($userId, $username, $hashedPassword);
            $stmt->fetch();

            if (password_verify($password, $hashedPassword)) {
                // Successful login → save session
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $username;
                $_SESSION['user_email'] = $email;

                echo "<div class='alert alert-success'>Login successful! Redirecting...</div>";
                header("refresh:2; url=index.php"); // redirect to dashboard/home page
                exit;
            } else {
                $errors['loginError'] = "Invalid email or password.";
            }
        } else {
            $errors['loginError'] = "No account found with this email.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php require('includes/links.php'); ?>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <!-- Login Form -->
                <div class="card shadow <?= $activeForm === 'login-form' ? '' : 'd-none' ?>" id="login-form">
                    <div class="card-body">
                        <h2 class="text-center mb-4">Login</h2>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                                <div class="text-danger"><?= $errors['email'] ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control">
                                <div class="text-danger"><?= $errors['password'] ?></div>
                            </div>
                            <div class="mb-3 text-end">
                                <a href="#" class="text-decoration-none fw-semibold text-primary">Forgot password?</a>
                            </div>
                            <button class="btn btn-success w-100" type="submit" name="login">Login</button>
                            <div class="text-danger text-center mt-2"><?= $errors['loginError'] ?></div>
                            <p class="mt-3 text-center">
                                Don't have an account?
                                <a href="#" onclick="showForm('register-form')">Register</a>
                            </p>
                        </form>
                    </div>
                </div>

                <!-- Register Form -->
                <div class="card shadow <?= $activeForm === 'register-form' ? '' : 'd-none' ?>" id="register-form">
                    <div class="card-body">
                        <h2 class="text-center mb-4">Register</h2>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                                <div class="text-danger"><?= $errors['username'] ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                <div class="text-danger"><?= $errors['email'] ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control">
                                <div class="text-danger"><?= $errors['password'] ?></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="confirmPassword" class="form-control">
                                <div class="text-danger"><?= $errors['confirmPassword'] ?></div>
                            </div>
                            <button class="btn btn-success w-100 text-decoration-none" type="submit" name="register">Register</button>
                            <p class="mt-3 text-center">
                                Already have an account?
                                <a href="#" onclick="showForm('login-form')">Login</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showForm(formId) {
            document.getElementById('login-form').classList.add('d-none');
            document.getElementById('register-form').classList.add('d-none');
            document.getElementById(formId).classList.remove('d-none');
        }
    </script>
</body>
</html>
