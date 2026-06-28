<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}
?>
<?php
// --- 1. DATABASE CONNECTION ---
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_database";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Sorry, we failed to connect: " . mysqli_connect_error());
}

$message = "";

// --- 2. DELETE LOGIC ---
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    // reg_no primary key ya unique identifier ke roop me use ho rha hai
    $sql = "DELETE FROM admission_form WHERE reg_no = '$id'";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    <strong>Success!</strong> Record successfully deleted.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <strong>Error!</strong> Failed to delete record: " . mysqli_error($conn) . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
}

// --- 3. UPDATE LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_record'])) {
    $original_reg_no = mysqli_real_escape_string($conn, $_POST['original_reg_no']);
    
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $branch = mysqli_real_escape_string($conn, trim($_POST['branch']));
    $roll_no = mysqli_real_escape_string($conn, trim($_POST['roll_no']));
    $reg_no = mysqli_real_escape_string($conn, trim($_POST['reg_no']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone_no']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email_id']));
    $sem = mysqli_real_escape_string($conn, trim($_POST['sem']));
    $Gender = mysqli_real_escape_string($conn, isset($_POST['gender']) ? $_POST['gender'] : 'Not Specified');
    $mother_name = mysqli_real_escape_string($conn, trim($_POST['mother_name']));
    $father_name = mysqli_real_escape_string($conn, trim($_POST['father_name']));
    $pt_phone_no = mysqli_real_escape_string($conn, trim($_POST['pt_phone_no']));
    $pm_state = mysqli_real_escape_string($conn, trim($_POST['pm_state']));
    $pm_district = mysqli_real_escape_string($conn, trim($_POST['pm_district']));
    $pm_address = mysqli_real_escape_string($conn, trim($_POST['pm_address']));
    $pm_pincode = mysqli_real_escape_string($conn, trim($_POST['pm_pincode']));
    $cs_state = mysqli_real_escape_string($conn, trim($_POST['cs_state']));
    $cs_district = mysqli_real_escape_string($conn, trim($_POST['cs_district']));
    $cs_address = mysqli_real_escape_string($conn, trim($_POST['cs_address']));
    $cs_pincode = mysqli_real_escape_string($conn, trim($_POST['cs_pincode']));

    $sql = "UPDATE admission_form SET 
            name = '$name', branch = '$branch', roll_no = '$roll_no', reg_no = '$reg_no', 
            phone_no = '$phone', email_id = '$email', sem = '$sem', gender = '$Gender', 
            mother_name = '$mother_name', father_name = '$father_name', pt_phone_no = '$pt_phone_no', 
            pm_state = '$pm_state', pm_district = '$pm_district', pm_address = '$pm_address', pm_pincode = '$pm_pincode', 
            cs_state = '$cs_state', cs_district = '$cs_district', cs_address = '$cs_address', cs_pincode = '$cs_pincode' 
            WHERE reg_no = '$original_reg_no'";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    <strong>Success!</strong> Student record updated successfully!
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    } else {
        $message = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                    <strong>Error!</strong> Update failed: " . mysqli_error($conn) . "
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                    </div>";
    }
}

// --- 4. EDIT BUTTON CLICK LOGIC (Form fetcher) ---
$edit_mode = false;
$row = [];

if (isset($_GET['edit_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['edit_id']);
    $sql = "SELECT * FROM admission_form WHERE reg_no = '$id'";
    $res = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($res)) {
        $edit_mode = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Database Management Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .panel-card { border: none; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.05); }
        .table-responsive { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .table th { background-color: #4f46e5 !important; color: white !important; font-weight: 600; font-size: 0.9rem; white-space: nowrap; }
        .table td { font-size: 0.88rem; vertical-align: middle; }
    </style>
</head>
<body>

<div class="container-fluid my-5 px-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Student Admin Dashboard</h2>
            <p class="text-muted m-0">Manage student admissions, updates, and records</p>
        </div>
        <a href="index.php" class="btn btn-primary fw-semibold">+ Add New Student</a>
    </div>
<?php echo $message; ?>
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle m-0">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Actions</th>
                    <th>Name</th>
                    <th>Branch</th>
                    <th>Roll No.</th>
                    <th>Reg No.</th>
                    <th>Phone</th>
                    <th>Email ID</th>
                    <th>Sem</th>
                    <th>Gender</th>
                    <th>Mother Name</th>
                    <th>Father Name</th>
                    <th>Parents Phone</th>
                    <th>Permanent Address</th>
                    <th>Corresponding Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM admission_form";
                $result = mysqli_query($conn, $sql);
                $sr_no = 0;

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $sr_no++;
                        echo "<tr>";
                        echo "<td>" . $sr_no . "</td>";
                        
                        // Action Buttons (Edit & Delete Links)
                        echo "<td>
                                <div class='d-flex gap-1'>
                                    <a href='index.php?edit_id=" . urlencode($row['reg_no']) . "' class='btn btn-sm btn-warning fw-semibold'>Edit</a>
                                    <a href='updateEdit.php?delete_id=" . urlencode($row['reg_no']) . "' class='btn btn-sm btn-danger fw-semibold' onclick='return confirm(\"Do you really want to delete this student data?\")'>Delete</a>
                                </div>
                              </td>";
                              
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['branch']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['roll_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['reg_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['phone_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['email_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['sem']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['mother_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['father_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['pt_phone_no']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['pm_address'] . ", " . $row['pm_district'] . ", " . $row['pm_state'] . " - " . $row['pm_pincode']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['cs_address'] . ", " . $row['cs_district'] . ", " . $row['cs_state'] . " - " . $row['cs_pincode']) . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='15' class='text-center text-muted py-4'>No records found in database</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>