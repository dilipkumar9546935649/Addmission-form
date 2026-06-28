<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_database";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("<h2>Direct access not allowed!</h2>");
}

$name = $_POST['name'];
$branch = $_POST['branch'];
$roll_no = $_POST['roll_no'];
$reg_no = $_POST['reg_no'];
$phone_no = $_POST['phone_no'];
$email_id = $_POST['email_id'];
$sem = isset($_POST['sem']) ? $_POST['sem'] : '';
$gender = isset($_POST['gender']) ? $_POST['gender'] : "Not Specified";
$mother_name = $_POST['mother_name'];
$father_name = $_POST['father_name'];
$pt_phone_no = $_POST['pt_phone_no'];
$pm_state = isset($_POST['pm_state']) ? $_POST['pm_state'] : '';
$pm_district = isset($_POST['pm_district']) ? $_POST['pm_district'] : '';
$pm_address = $_POST['pm_address'];
$pm_pincode = $_POST['pm_pincode'];
$cs_state = isset($_POST['cs_state']) ? $_POST['cs_state'] : '';
$cs_district = isset($_POST['cs_district']) ? $_POST['cs_district'] : '';
$cs_address = $_POST['cs_address'];
$cs_pincode = $_POST['cs_pincode'];
$t_c = $_POST['t_c'];

if(isset($_POST['update_record']))
{
    $original_reg_no = $_POST['original_reg_no'];

    $sql = "UPDATE admission_form SET
            name = '$name',
            branch = '$branch',
            roll_no = '$roll_no',
            reg_no = '$reg_no',
            phone_no = '$phone_no',
            email_id = '$email_id',
            sem = '$sem',
            gender = '$gender',
            mother_name = '$mother_name',
            father_name = '$father_name',
            pt_phone_no = '$pt_phone_no',
            pm_address = '$pm_address',
            pm_district = '$pm_district',
            pm_state = '$pm_state',
            pm_pincode = '$pm_pincode',
            cs_address = '$cs_address',
            cs_district = '$cs_district',
            cs_state = '$cs_state',
            cs_pincode = '$cs_pincode'
            WHERE reg_no='$original_reg_no'";

    mysqli_query($conn,$sql);

    header("Location: updateEdit.php?updated=1");
    exit();
}
if(isset($_POST['final_submit'])) {
    $sql = "INSERT INTO admission_form (name, branch, roll_no, reg_no, phone_no, email_id, sem, gender, mother_name, father_name, pt_phone_no, pm_state, pm_district, pm_address, pm_pincode, cs_state, cs_district, cs_address, cs_pincode) 
    VALUES ('$name', '$branch', '$roll_no', '$reg_no', '$phone_no', '$email_id', '$sem', '$gender', '$mother_name', '$father_name', '$pt_phone_no', '$pm_state', '$pm_district', '$pm_address', '$pm_pincode', '$cs_state', '$cs_district', '$cs_address', '$cs_pincode')";
    if(mysqli_query($conn,$sql)){
        header("Location: index.php?success=1");
        exit();
    }
    else{
        header("Location: index.php?error=1");
        exit();
    }
}


if(!isset($_POST['final_submit'])) {
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .form-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        }

        .section-title {
            background-color: #e9ecef;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #495057;
            margin-top: 1.5rem;
            margin-bottom: 1.2rem;
        }

        .needbtn {
            display: flex;
            flex-direction: row;
            justify-content: right;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Main Card -->
                <div class="card form-card p-4 p-md-5 bg-white">

                    <!-- College Header -->
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary">Application Form Preview</h2>
                        <p class="text-muted">Please verify your details before final submission</p>
                        <hr class="my-4">
                    </div>

                    <form action="output.php" method="post">

                        <!-- 1. Student Details -->
                        <div class="section-title">Student Details</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p><strong>Name:</strong>
                                    <?php echo $name; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Branch:</strong>
                                    <?php echo $branch; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Roll No:</strong>
                                    <?php echo $roll_no; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Registration No:</strong>
                                    <?php echo $reg_no; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Phone No:</strong>
                                    <?php echo $phone_no; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Email ID:</strong>
                                    <?php echo $email_id; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Semester:</strong>
                                    <?php echo $sem; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Gender:</strong>
                                    <?php echo $gender; ?>
                                </p>
                            </div>
                        </div>

                        <!-- 2. Parental Details -->
                        <div class="section-title">Parental Details</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p><strong>Mother's Name:</strong>
                                    <?php echo $mother_name; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Father's Name:</strong>
                                    <?php echo $father_name; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Parents Phone No:</strong>
                                    <?php echo $pt_phone_no; ?>
                                </p>
                            </div>
                        </div>

                        <!-- 3. Permanent Address Details -->
                        <div class="section-title">Permanent Address Details</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p><strong>State:</strong>
                                    <?php echo $pm_state; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>District:</strong>
                                    <?php echo $pm_district; ?>
                                </p>
                            </div>
                            <div class="col-12">
                                <p><strong>Address:</strong>
                                    <?php echo $pm_address; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Pincode:</strong>
                                    <?php echo $pm_pincode; ?>
                                </p>
                            </div>
                        </div>

                        <!-- 4. Corresponding Address Details -->
                        <div class="section-title">Corresponding Address Details</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <p><strong>State:</strong>
                                    <?php echo $cs_state; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>District:</strong>
                                    <?php echo $cs_district; ?>
                                </p>
                            </div>
                            <div class="col-12">
                                <p><strong>Address:</strong>
                                    <?php echo $cs_address; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Pincode:</strong>
                                    <?php echo $cs_pincode; ?>
                                </p>
                            </div>
                        </div>
                        <br>
                        <!-- Terms and Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="t_c" id="t_c" value="I agree" disabled checked>
                            <p><strong>Terms & Conditions :
                                    <?php echo $t_c; ?>
                                </strong>
                            </p>
                            <div class="needbtn">
                                <a href="help.php" class="text-decoration-none small fw-bold text-primary">Need
                                    help?</a>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <?php
                            foreach($_POST as $key => $value)
                            {
                                echo "<input type='hidden' name='$key' value='".htmlspecialchars($value)."'>";
                            }
                            
                        ?>
                        <div class="d-flex gap-2">
                            <button type="submit" name="final_submit" class="btn btn-success">Final Submit</button>
                            <a href="javascript:history.back()" class="btn btn-secondary">Edit Form</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>
<?php
}
?>