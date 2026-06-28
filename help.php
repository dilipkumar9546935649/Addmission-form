<?php
$message="";
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "student_database";

    $conn = mysqli_connect($servername, $username, $password, $database);

    if (!$conn) {
        die("Database Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST['name'];
    $email = $_POST['email'];
    $st_query = $_POST['st_query'];

    $sql = "INSERT INTO query(name,email,st_query) VALUES('$name','$email','$st_query')";
    $result = mysqli_query($conn,$sql);

    if($result){
        echo $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
        <strong>Success!</strong> Message submitted successfully!
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
        
        }else{
        echo $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
        <strong>Error!</strong> We are facing some technical issues, message not submitted!
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Need help</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .terms-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }

        .terms-box {
            max-height: 400px;
            overflow-y: scroll;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
        }

        .form-section {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }
        .row:has(:required) .form-label::before {
            content: "* ";
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="text-center mb-5">
                    <h2 class="fw-bold text-primary">Govt. Polytechnic Gulzarbagh, Patna-7</h2>
                    <p class="text-muted">Support & Help Center</p>
                    <hr class="w-25 mx-auto text-primary" style="height: 3px;">
                </div>

                <div class="form-section p-4 p-md-5">
                    <h4 class="mb-2 fw-semibold text-danger">Facing Any Problem?</h4>
                    <p class="text-muted mb-4">If you are facing any issues while filling out the form, making the fee
                        payment, or
                        entering details, please submit your details and the problem below. Our technical team will
                        contact you
                        shortly.
                    </p>

                    <form action="help.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="studentName" class="form-label fw-medium">Full Name</label>
                                <input type="text" class="form-control" id="studentName" name="name" required
                                    placeholder="Enter your full name">
                            </div>
                            <div class="col-md-6">
                                <label for="studentEmail" class="form-label fw-medium">Email Address</label>
                                <input type="email" class="form-control" id="studentEmail" name="email" required
                                    placeholder="name@example.com">
                            </div>
                            <div class="col-12">
                                <label for="problemDescription" class="form-label fw-medium">Describe your
                                    problem</label>
                                <textarea class="form-control" id="problemDescription" name="st_query" rows="4" required
                                    placeholder="Write about your problem in detail (e.g., payment failed, registration number not found)..."></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold">Submit Issue</button>
                            </div>

                        </div>
                    </form>
                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none text-secondary">← Back to Application Form</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>