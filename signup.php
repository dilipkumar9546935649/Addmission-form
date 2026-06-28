<?php
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "student_database";

    $conn = mysqli_connect($servername, $username, $password, $database);

    if (!$conn) {
        die("Database Connection failed: " . mysqli_connect_error());
    }

    // Input sanitization to protect from SQL injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);
    $cnfm_password = trim($_POST['cnfm_password']);

    if ($password !== $cnfm_password) {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
        <strong>Error!</strong> Password and Confirm Password do not match!
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
    } else {
        // Securely hashing the password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Check if username already exists
        $check_sql = "SELECT * FROM admin WHERE username='$username'";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $message = "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
            <strong>Warning!</strong> Username already exists. Try another one!
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
        } else {
            // INSERT statement using the $hashed_password variable
            $sql = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                <strong>Success!</strong> Account created successfully! <a href='login.php' class='alert-link'>Click here to Login</a>.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            } else {
                $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                <strong>Error!</strong> Failed to register due to technical issues.
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
            }
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal Signup - GP Gulzarbagh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            background-color: #1e293b;
            color: #ffffff;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            padding: 25px;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
            border-color: #3b82f6;
        }
        .btn-login {
            background: linear-gradient(90deg, #4f46e5 0%, #3b82f6 100%);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            color: white;
        }
    </style>
</head>
<body>

<div class="container p-3">
    <div class="row justify-content-center">
        <div class="col-12 d-flex justify-content-center">
            
            <div class="card login-card">
                
                <div class="login-header text-center">
                    <h4 class="fw-bold m-0">Admin Registration</h4>
                    <small class="text-white-50">Create a new admin account</small>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <?php echo $message; ?>
                    
                    <form action="signup.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="Enter admin username" required autocomplete="off">
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Enter password" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">Confirm Password</label>
                            <input type="password" name="cnfm_password" class="form-control form-control-lg" placeholder="Enter confirm password" required>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <button type="submit" name="submit" class="btn btn-login btn-lg fw-bold py-2.5 rounded-3 shadow-sm">Register Account</button><br>
                            <a style="text-align: right" href="help.php" class="text-decoration-none small fw-bold text-primary">Need help?</a>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-transparent border-0 text-center pb-4">
                    <span class="text-muted small">Already have an account? </span>
                    <a href="login.php" class="text-decoration-none small fw-bold text-primary">Login here</a>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>