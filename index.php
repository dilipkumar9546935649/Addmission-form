<?php
$edit_mode = false;
$row = [];

if(isset($_GET['edit_id']))
{
    $edit_mode = true;
    $conn = mysqli_connect("localhost","root","","student_database");
    $id = mysqli_real_escape_string($conn,$_GET['edit_id']);
    $sql = "SELECT * FROM admission_form WHERE reg_no='$id'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form - GP Gulzarbagh</title>
    <!-- Bootstrap 5 CSS -->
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
        .needbtn{
            display: flex;
            flex-direction:row;
            justify-content: right;
        }
        .row:has(:required) .form-label::before {
            content: " * ";
            color: #dc3545;
            font-weight: bold;
        }
        
    </style>
</head>
<body>
<?php
if(isset($_GET['success']))
{
?>
<div class="alert alert-success alert-dismissible fade show">
    🎉 Application Submitted Successfully!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
}

if(isset($_GET['error']))
{
?>
<div class="alert alert-danger alert-dismissible fade show">
    ❌ Error while submitting application.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php
}
?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Main Card -->
            <div class="card form-card p-4 p-md-5 bg-white">
                
                <!-- College Header -->
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary">Govt. Polytechnic Gulzarbagh, Patna-7</h2>
                    <p class="text-muted">Application Form for 3rd Sem Admission</p>
                    <hr class="my-4">
                </div>

                <form action="output.php" method="post">
                    
                    <!-- 1. Student Details -->
                    <div class="section-title">Student Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Name</label>
                            <input id="name" type="text" name="name" class="form-control"  value="<?php echo $edit_mode ? $row['name'] : ''; ?>" required placeholder="Enter your name here...">
                        </div>
                        <div class="col-md-6">
                            <label for="branch" class="form-label fw-semibold">Branch</label>
                            <input id="branch" type="text" name="branch" class="form-control" value="<?php echo $edit_mode ? $row['branch'] : ''; ?>" required placeholder="Enter your branch name here...">
                        </div>
                        <div class="col-md-6">
                            <label for="roll_no" class="form-label fw-semibold">Roll No.</label>
                            <input id="roll_no" type="text" pattern="[0-9]{2,3}/[A-Z]{1,3}/[0-9]{2}" title="format : '123/ABC/12' | ex- '05/CSE/25'" name="roll_no" minlength="7" maxlength="10" class="form-control" value="<?php echo $edit_mode ? $row['roll_no'] : ''; ?>" required placeholder="Enter your roll no. here...">
                        </div>
                        <div class="col-md-6">
                            <label for="reg_no" class="form-label fw-semibold">Registration No.</label>
                            <input id="reg_no" type="tel" pattern="[0-9]{12}" name="reg_no" minlength="12" maxlength="12" class="form-control" value="<?php echo $edit_mode ? $row['reg_no'] : ''; ?>" required placeholder="Enter your registration no. here...">
                        </div>
                        <div class="col-md-6">
                            <label for="phone_no" class="form-label fw-semibold">Phone No.</label>
                            <input id="phone_no" type="tel" pattern="[0-9]{10}" name="phone_no" minlength="10" maxlength="10" class="form-control" value="<?php echo $edit_mode ? $row['phone_no'] : ''; ?>" required placeholder="Enter your phone no. here...">
                        </div>
                        <div class="col-md-6">
                            <label for="email_id" class="form-label fw-semibold">Email ID</label>
                            <input id="email_id" type="email" name="email_id" class="form-control" value="<?php echo $edit_mode ? $row['email_id'] : ''; ?>" required placeholder="Enter your email address here...">
                        </div>
                        <div class="col-md-6">
                            <label for="sem" class="form-label fw-semibold">Semester</label>
                            <select id="sem" name="sem" class="form-select" value="<?php echo $edit_mode ? $row['sem'] : ''; ?>" required>
                                <option disabled selected>Select Semester</option>
                                <option value="1st sem" <?php if($edit_mode && $row['sem']=="1st sem") echo "selected"; ?>>1st sem</option>
                                <option value="2nd sem" <?php if($edit_mode && $row['sem']=="2nd sem") echo "selected"; ?>>2nd sem</option>
                                <option value="3rd sem" <?php if($edit_mode && $row['sem']=="3rd sem") echo "selected"; ?>>3rd sem</option>
                                <option value="4th sem" <?php if($edit_mode && $row['sem']=="4th sem") echo "selected"; ?>>4th sem</option>
                                <option value="5th sem" <?php if($edit_mode && $row['sem']=="5th sem") echo "selected"; ?>>5th sem</option>
                                <option value="6th sem" <?php if($edit_mode && $row['sem']=="6th sem") echo "selected"; ?>>6th sem</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="gender" class="form-label d-block fw-semibold">Gender</label>
                            <div class="mt-2" value="<?php echo $edit_mode ? $row['gender'] : ''; ?>">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="male" value="male" required <?php if($edit_mode && $row['gender']=='male') echo 'checked'; ?>>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="female" value="female" <?php if($edit_mode && $row['gender']=='female') echo 'checked'; ?>>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="other" value="other" <?php if($edit_mode && $row['gender']=='other') echo 'checked'; ?>>
                                    <label class="form-check-label" for="other">Other</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Parental Details -->
                    <div class="section-title">Parental Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="mother_name" class="form-label fw-semibold">Mother's Name</label>
                            <input id="mother_name" type="text" name="mother_name" class="form-control" value="<?php echo $edit_mode ? $row['mother_name'] : ''; ?>" required placeholder="Enter your mother's name here...">
                        </div>
                        <div class="col-md-6">
                            <label for="father_name" class="form-label fw-semibold">Father's Name</label>
                            <input id="father_name" type="text" name="father_name" class="form-control" value="<?php echo $edit_mode ? $row['father_name'] : ''; ?>" required placeholder="Enter your father's name here...">
                        </div>
                        <div class="col-md-6">
                            <label for="pt_phone_no" class="form-label fw-semibold">Parents Phone No.</label>
                            <input id="pt_phone_no" type="tel" pattern="[0-9]{10}" name="pt_phone_no" minlength="10" maxlength="10" class="form-control" value="<?php echo $edit_mode ? $row['pt_phone_no'] : ''; ?>" required placeholder="Enter your parents phone no. here...">
                        </div>
                    </div>

                    <!-- 3. Permanent Address Details -->
                    <div class="section-title">Permanent Address Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="pm_state" class="form-label fw-semibold">State</label>
                            <select id="pm_state" required name="pm_state" class="form-select">
                                <option disabled selected>Select State</option>
                                <option value="bihar" <?php if($edit_mode && $row['pm_state'] == "bihar") echo "selected"; ?>>Bihar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="pm_district" class="form-label fw-semibold">District</label>
                            <select id="pm_district" required name="pm_district" class="form-select" value="<?php echo $edit_mode ? $row['pm_district'] : ''; ?>" >
                                <option disabled selected>Select District</option>
                                <option value="araria" <?php if($edit_mode && $row['pm_district'] == "araria") echo "selected"; ?>>Araria</option>
                                <option value="arwal" <?php if($edit_mode && $row['pm_district'] == "arwal") echo "selected"; ?>>Arwal</option>
                                <option value="aurangabad" <?php if($edit_mode && $row['pm_district'] == "aurangabad") echo "selected"; ?>>Aurangabad</option>
                                <option value="banka" <?php if($edit_mode && $row['pm_district'] == "banka") echo "selected"; ?>>Banka</option>
                                <option value="begusarai" <?php if($edit_mode && $row['pm_district'] == "begusarai") echo "selected"; ?>>Begusarai</option>
                                <option value="bhagalpur" <?php if($edit_mode && $row['pm_district'] == "bhagalpur") echo "selected"; ?>>Bhagalpur</option>
                                <option value="bhojpur" <?php if($edit_mode && $row['pm_district'] == "bhojpur") echo "selected"; ?>>Bhojpur</option>
                                <option value="buxar" <?php if($edit_mode && $row['pm_district'] == "buxar") echo "selected"; ?>>Buxar</option>
                                <option value="darbhanga" <?php if($edit_mode && $row['pm_district'] == "darbhanga") echo "selected"; ?>>Darbhanga</option>
                                <option value="east-champaran" <?php if($edit_mode && $row['pm_district'] == "east-champaran") echo "selected"; ?>>East Champaran</option>
                                <option value="gaya" <?php if($edit_mode && $row['pm_district'] == "gaya") echo "selected"; ?>>Gaya</option>
                                <option value="gopalganj" <?php if($edit_mode && $row['pm_district'] == "gopalganj") echo "selected"; ?>>Gopalganj</option>
                                <option value="jamui" <?php if($edit_mode && $row['pm_district'] == "jamui") echo "selected"; ?>>Jamui</option>
                                <option value="jehanabad" <?php if($edit_mode && $row['pm_district'] == "jehanabad") echo "selected"; ?>>Jehanabad</option>
                                <option value="kaimur" <?php if($edit_mode && $row['pm_district'] == "kaimur") echo "selected"; ?>>Kaimur</option>
                                <option value="katihar" <?php if($edit_mode && $row['pm_district'] == "katihar") echo "selected"; ?>>Katihar</option>
                                <option value="khagaria" <?php if($edit_mode && $row['pm_district'] == "khagaria") echo "selected"; ?>>Khagaria</option>
                                <option value="kishanganj" <?php if($edit_mode && $row['pm_district'] == "kishanganj") echo "selected"; ?>>Kishanganj</option>
                                <option value="lakhisarai" <?php if($edit_mode && $row['pm_district'] == "lakhisarai") echo "selected"; ?>>Lakhisarai</option>
                                <option value="madhepura" <?php if($edit_mode && $row['pm_district'] == "madhepura") echo "selected"; ?>>Madhepura</option>
                                <option value="madhubani" <?php if($edit_mode && $row['pm_district'] == "madhubani") echo "selected"; ?>>Madhubani</option>
                                <option value="munger" <?php if($edit_mode && $row['pm_district'] == "munger") echo "selected"; ?>>Munger</option>
                                <option value="muzaffarpur" <?php if($edit_mode && $row['pm_district'] == "muzaffarpur") echo "selected"; ?>>Muzaffarpur</option>
                                <option value="nalanda" <?php if($edit_mode && $row['pm_district'] == "nalanda") echo "selected"; ?>>Nalanda</option>
                                <option value="nawada" <?php if($edit_mode && $row['pm_district'] == "nawada") echo "selected"; ?>>Nawada</option>
                                <option value="patna" <?php if($edit_mode && $row['pm_district'] == "patna") echo "selected"; ?>>Patna</option>
                                <option value="purnia" <?php if($edit_mode && $row['pm_district'] == "purnia") echo "selected"; ?>>Purnia</option>
                                <option value="rohtas" <?php if($edit_mode && $row['pm_district'] == "rohtas") echo "selected"; ?>>Rohtas</option>
                                <option value="saharsa" <?php if($edit_mode && $row['pm_district'] == "saharsa") echo "selected"; ?>>Saharsa</option>
                                <option value="samastipur" <?php if($edit_mode && $row['pm_district'] == "samastipur") echo "selected"; ?>>Samastipur</option>
                                <option value="saran" <?php if($edit_mode && $row['pm_district'] == "saran") echo "selected"; ?>>Saran</option>
                                <option value="sheikhpura" <?php if($edit_mode && $row['pm_district'] == "sheikhpura") echo "selected"; ?>>Sheikhpura</option>
                                <option value="sheohar" <?php if($edit_mode && $row['pm_district'] == "sheohar") echo "selected"; ?>>Sheohar</option>
                                <option value="sitamarhi" <?php if($edit_mode && $row['pm_district'] == "sitamarhi") echo "selected"; ?>>Sitamarhi</option>
                                <option value="siwan" <?php if($edit_mode && $row['pm_district'] == "siwan") echo "selected"; ?>>Siwan</option>
                                <option value="supaul" <?php if($edit_mode && $row['pm_district'] == "supaul") echo "selected"; ?>>Supaul</option>
                                <option value="vaishali" <?php if($edit_mode && $row['pm_district'] == "vaishali") echo "selected"; ?>>Vaishali</option>
                                <option value="west-champaran" <?php if($edit_mode && $row['pm_district'] == "west-champaran") echo "selected"; ?>>West Champaran</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="pm_address" class="form-label fw-semibold">Address</label>
                            <textarea id="pm_address" name="pm_address" rows="2" class="form-control" required placeholder="Enter your full address here..."><?php echo $edit_mode ? $row['pm_address'] : ''; ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="pm_pincode" class="form-label fw-semibold">Pincode</label>
                            <input id="pm_pincode" type="tel" pattern="[0-9]{6}" name="pm_pincode" minlength="6" maxlength="6" class="form-control" value="<?php echo $edit_mode ? $row['pm_pincode'] : ''; ?>" required placeholder="Enter your pincode here...">
                        </div>
                    </div>

                    <!-- 4. Corresponding Address Details -->
                    <div class="section-title">Corresponding Address Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="cs_state" class="form-label fw-semibold">State</label>
                            <select id="cs_state" required name="cs_state" class="form-select">
                                <option disabled selected>Select State</option>
                                <option value="bihar" <?php if($edit_mode && $row['cs_state']== "bihar") echo "selected"; ?>>Bihar</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="cs_district" class="form-label fw-semibold">District</label>
                            <select id="cs_district" required name="cs_district" class="form-select" value="<?php echo $edit_mode ? $row['cs_district'] : ''; ?>" >
                                <option disabled selected>Select District</option>
                                <option value="araria" <?php if($edit_mode && $row['cs_district'] == "araria") echo "selected"; ?>>Araria</option>
                                <option value="arwal" <?php if($edit_mode && $row['cs_district'] == "arwal") echo "selected"; ?>>Arwal</option>
                                <option value="aurangabad" <?php if($edit_mode && $row['cs_district'] == "aurangabad") echo "selected"; ?>>Aurangabad</option>
                                <option value="banka" <?php if($edit_mode && $row['cs_district'] == "banka") echo "selected"; ?>>Banka</option>
                                <option value="begusarai" <?php if($edit_mode && $row['cs_district'] == "begusarai") echo "selected"; ?>>Begusarai</option>
                                <option value="bhagalpur" <?php if($edit_mode && $row['cs_district'] == "bhagalpur") echo "selected"; ?>>Bhagalpur</option>
                                <option value="bhojpur" <?php if($edit_mode && $row['cs_district'] == "bhojpur") echo "selected"; ?>>Bhojpur</option>
                                <option value="buxar" <?php if($edit_mode && $row['cs_district'] == "buxar") echo "selected"; ?>>Buxar</option>
                                <option value="darbhanga" <?php if($edit_mode && $row['cs_district'] == "darbhanga") echo "selected"; ?>>Darbhanga</option>
                                <option value="east-champaran" <?php if($edit_mode && $row['cs_district'] == "east-champaran") echo "selected"; ?>>East Champaran</option>
                                <option value="gaya" <?php if($edit_mode && $row['cs_district'] == "gaya") echo "selected"; ?>>Gaya</option>
                                <option value="gopalganj" <?php if($edit_mode && $row['cs_district'] == "gopalganj") echo "selected"; ?>>Gopalganj</option>
                                <option value="jamui" <?php if($edit_mode && $row['cs_district'] == "jamui") echo "selected"; ?>>Jamui</option>
                                <option value="jehanabad" <?php if($edit_mode && $row['cs_district'] == "jehanabad") echo "selected"; ?>>Jehanabad</option>
                                <option value="kaimur" <?php if($edit_mode && $row['cs_district'] == "kaimur") echo "selected"; ?>>Kaimur</option>
                                <option value="katihar" <?php if($edit_mode && $row['cs_district'] == "katihar") echo "selected"; ?>>Katihar</option>
                                <option value="khagaria" <?php if($edit_mode && $row['cs_district'] == "khagaria") echo "selected"; ?>>Khagaria</option>
                                <option value="kishanganj" <?php if($edit_mode && $row['cs_district'] == "kishanganj") echo "selected"; ?>>Kishanganj</option>
                                <option value="lakhisarai" <?php if($edit_mode && $row['cs_district'] == "lakhisarai") echo "selected"; ?>>Lakhisarai</option>
                                <option value="madhepura" <?php if($edit_mode && $row['cs_district'] == "madhepura") echo "selected"; ?>>Madhepura</option>
                                <option value="madhubani" <?php if($edit_mode && $row['cs_district'] == "madhubani") echo "selected"; ?>>Madhubani</option>
                                <option value="munger" <?php if($edit_mode && $row['cs_district'] == "munger") echo "selected"; ?>>Munger</option>
                                <option value="muzaffarpur" <?php if($edit_mode && $row['cs_district'] == "muzaffarpur") echo "selected"; ?>>Muzaffarpur</option>
                                <option value="nalanda" <?php if($edit_mode && $row['cs_district'] == "nalanda") echo "selected"; ?>>Nalanda</option>
                                <option value="nawada" <?php if($edit_mode && $row['cs_district'] == "nawada") echo "selected"; ?>>Nawada</option>
                                <option value="patna" <?php if($edit_mode && $row['cs_district'] == "patna") echo "selected"; ?>>Patna</option>
                                <option value="purnia" <?php if($edit_mode && $row['cs_district'] == "purnia") echo "selected"; ?>>Purnia</option>
                                <option value="rohtas" <?php if($edit_mode && $row['cs_district'] == "rohtas") echo "selected"; ?>>Rohtas</option>
                                <option value="saharsa" <?php if($edit_mode && $row['cs_district'] == "saharsa") echo "selected"; ?>>Saharsa</option>
                                <option value="samastipur" <?php if($edit_mode && $row['cs_district'] == "samastipur") echo "selected"; ?>>Samastipur</option>
                                <option value="saran" <?php if($edit_mode && $row['cs_district'] == "saran") echo "selected"; ?>>Saran</option>
                                <option value="sheikhpura" <?php if($edit_mode && $row['cs_district'] == "sheikhpura") echo "selected"; ?>>Sheikhpura</option>
                                <option value="sheohar" <?php if($edit_mode && $row['cs_district'] == "sheohar") echo "selected"; ?>>Sheohar</option>
                                <option value="sitamarhi" <?php if($edit_mode && $row['cs_district'] == "sitamarhi") echo "selected"; ?>>Sitamarhi</option>
                                <option value="siwan" <?php if($edit_mode && $row['cs_district'] == "siwan") echo "selected"; ?>>Siwan</option>
                                <option value="supaul" <?php if($edit_mode && $row['cs_district'] == "supaul") echo "selected"; ?>>Supaul</option>
                                <option value="vaishali" <?php if($edit_mode && $row['cs_district'] == "vaishali") echo "selected"; ?>>Vaishali</option>
                                <option value="west-champaran" <?php if($edit_mode && $row['cs_district'] == "west-champaran") echo "selected"; ?>>West Champaran</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="cs_address" class="form-label fw-semibold">Address</label>
                            <textarea id="cs_address" name="cs_address" rows="2" class="form-control" required placeholder="Enter your full address here..."><?php echo $edit_mode ? $row['cs_address'] : ''; ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="cs_pincode" class="form-label fw-semibold">Pincode</label>
                            <input id="cs_pincode" type="tel" pattern="[0-9]{6}" name="cs_pincode"  minlength="6" maxlength="6" class="form-control" value="<?php echo $edit_mode ? $row['cs_pincode'] : ''; ?>" required placeholder="Enter your pincode here...">
                        </div>
                    </div>
                    <br>
                    <!-- Terms and Conditions -->
                    <div class="form-check mb-4">
                        <?php if($edit_mode){ ?>
                            <input class="form-check-input" type="checkbox" name="t_c" id="t_c" required value="I agree" disabled checked>
                            <label class="form-check-label" for="t_c">
                                I agree to the <a target="_blank" href="t_c.php" class="text-decoration-none">Terms & Conditions</a>
                            </label>
                            <?php } else { ?>
                            <input class="form-check-input" type="checkbox" name="t_c" id="t_c" required value="I agree">
                            <label class="form-check-label" for="t_c">
                                I agree to the <a target="_blank" href="t_c.php" class="text-decoration-none">Terms & Conditions</a>
                            </label>
                            <div class="needbtn" >
                                <a href="help.php" class="text-decoration-none small fw-bold text-primary">Need help?</a>
                            </div>
                            </div>
                        <?php } ?>
                        

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2">
                        <?php if($edit_mode){ ?>
                        <input type="hidden" name="original_reg_no" value="<?php echo $row['reg_no']; ?>">
                        <button type="submit" name="update_record" class="btn btn-warning">Update Record</button>
                        <a href="updateEdit.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                        <?php } else { ?>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Submit Application</button>
                        <button type="reset" class="btn btn-outline-secondary px-4 py-2">Clear</button>
                        <?php } ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>