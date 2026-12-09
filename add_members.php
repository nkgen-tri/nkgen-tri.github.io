<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$response = array('success' => False,'message' => '');


$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

$membershipsectorQuery = "SELECT id, sector_type FROM tbl_sector";
$membershipsectorResult = $conn->query($membershipsectorQuery);



function generateUniqueFileName($originalName) {
    $timestamp = time();
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $uniqueName = $timestamp . '_' . uniqid() . '.' . $extension;
    return $uniqueName;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = $_POST['firstname'];
	$middlename = $_POST['middlename'];
	$lastname = $_POST['lastname'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $contactNumber = $_POST['contactNumber'];
    $idnumber = $_POST['idnumber'];
    $address = $_POST['address'];
    $precintnumber = $_POST['precintnumber'];
    $sector = $_POST['sector'];
    $beneresib = $_POST['beneresib'];
    $membershipType = $_POST['membershipType'];

 
$dobDate = new DateTime($dob);
$today   = new DateTime();
$age     = $dobDate->diff($today)->y;


    $membershipNumber = 'LCW-' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);



    if (!empty($_FILES['photo']['name'])) {
        $uploadedPhoto = $_FILES['photo'];
        $uniquePhotoName = generateUniqueFileName($uploadedPhoto['name']);

        move_uploaded_file($uploadedPhoto['tmp_name'], 'uploads/member_photos/' . $uniquePhotoName);
        } else {
            $uniquePhotoName = 'default.jpg';
        }
		
			
		

    $check=mysqli_query($conn,"SELECT * FROM `members` WHERE `firstname` = '{$firstname}' AND `middlename` = '{$middlename}' AND `lastname` = '{$lastname}'");
    $checkrows=mysqli_num_rows($check);

   if($checkrows>0) {
$response['success'] = False;
 $response['message'] = 'Member Already Exist!' . $conn->error;
   } else {  
    //insert results from the form input
      $insertQuery = "INSERT INTO members (firstname, middlename, lastname, dob, age, gender, contact_number, idnumber, address, precintnumber, sector, beneresib, 
                    membership_type, membership_number, photo, created_at) 
                    VALUES ('$firstname','$middlename','$lastname', '$dob', '$age','$gender', '$contactNumber', '$idnumber', '$address', '$precintnumber', '$sector', '$beneresib', 
                            '$membershipType', '$membershipNumber', '$uniquePhotoName', NOW())";
			

	$response['success'] = True;
   $response['message'] = 'Member Successfully Added!' . $membershipNumber;
			
      $result = mysqli_query($conn, $insertQuery) or die('Error querying database.');

     
    }
	
    }





// Visit codeastro.com for more projects
?>



<?php include('includes/header.php');?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar- name\layout-footer-fixed">
<div class="wrapper">
    <?php include('includes/nav.php'); ?>

    <?php include('includes/sidebar.php'); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <?php include('includes/pagetitle.php'); ?>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Info boxes -->
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">

                        <?php if ($response['success']): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-check"></i> Success</h5>
                                <?php echo $response['message']; ?>
                            </div>
                        <?php elseif (!empty($response['message'])): ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <h5><i class="icon fas fa-ban"></i> Error</h5>
                                <?php echo $response['message']; ?>
                            </div>
                        <?php endif; ?>
                        <!-- Visit codeastro.com for more projects -->
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-keyboard"></i> Add Member Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="firstname">First Name</label>
                                            <input type="text" class="form-control" id="firstname" name="firstname"
                                                   placeholder="Enter First Name" required>   
                                        </div>
										<div class="col-sm-6">
                                           <label for="contactNumber">Contact Number</label>
                                            <input type="number" class="form-control" id="contactNumber"
                                                   name="contactNumber" maxlength = "11" placeholder="Enter contact number" required>
                                        </div>
										<div class="col-sm-6">
										 <label for="middlename">Middle Name</label>
                                            <input type="text" class="form-control" id="middlename" name="middlename"
                                                   placeholder="Enter Middle Name" required>
                                          
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="dob">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" name="dob" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender" required>
                                                
                                                <option value="Female">Female</option>
                                                
                                            </select>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                           <label for="lastname">Last Name</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname"
                                                   placeholder="Enter Last Name" required>
                                          
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="idnumber">ID Number</label>
                                            <input type="text" class="form-control" id="idnumber" name="idnumber"
                                                   placeholder="Enter ID Number" required>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="address">Barangay</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                   placeholder="Enter Address" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="precintnumber">Precint Number</label>
                                            <input type="text" class="form-control" id="precintnumber" name="precintnumber"
                                                   placeholder="Enter Precint Number" required>
                                        </div>
                                    </div>
                                    <!-- Visit codeastro.com for more projects -->

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="sector">Sector</label>
                                             <select class="form-control" id="sector" name="sector" required>
                                         
										  <?php
                                            if ($membershipsectorQuery) {
                                                while ($row = $membershipsectorResult->fetch_assoc()) {
                                                    $currencyQuery = "SELECT currency FROM settings";
                                                    $currencyResult = $conn->query($currencyQuery);

                                                    if ($currencyResult->num_rows > 0) {
                                                        $currencyRow = $currencyResult->fetch_assoc();
                                                        $currencySymbol = $currencyRow['currency'];
                                                    } else {
                                                        $currencySymbol = '$';
                                                    }

                                                    echo "<option value='{$row['sector_type']}'>{$row['sector_type']}</option>";
                                                }
                                            } else {
                                                echo "Error: " . $conn->error;
                                            }
                                            ?>
                                        </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="beneresib">Benefits Received</label>
                                            <input type="text" class="form-control" id="beneresib" name="beneresib"
                                                   placeholder="Enter Benefits Received">
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                    <div class="col-sm-6">
                                        <label for="membershipType">Organization</label>
                                        <!-- Replace with a dynamic select box populated from the database -->
                                        <select class="form-control" id="membershipType" name="membershipType" required>
                                            <?php
                                            if ($membershipTypesResult) {
                                                while ($row = $membershipTypesResult->fetch_assoc()) {
                                                    $currencyQuery = "SELECT currency FROM settings";
                                                    $currencyResult = $conn->query($currencyQuery);

                                                    if ($currencyResult->num_rows > 0) {
                                                        $currencyRow = $currencyResult->fetch_assoc();
                                                        $currencySymbol = $currencyRow['currency'];
                                                    } else {
                                                        $currencySymbol = '$';
                                                    }

                                                    echo "<option value='{$row['id']}'>{$row['type']} - {$currencySymbol}{$row['amount']}</option>";
                                                }
                                            } else {
                                                echo "Error: " . $conn->error;
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="photo">Member Photo</label>
                                        <input type="file" class="form-control-file" id="photo" name="photo">
                                    </div>
                                </div>

                                </div>
                                <!-- /.card-body -->

                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                        <!-- /.card -->

                    </div>
                    <!--/.col (left) -->

                </div>
                <!-- /.row -->
                <!-- Visit codeastro.com for more projects -->

            </div><!--/. container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
	<script src="includes/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Restrict only letters (A-Z, a-z), spaces, and periods if needed
    $('#firstname, #middlename, #lastname').on('keypress', function(e) {
        var char = String.fromCharCode(e.which);
        if (!/^[a-zA-Z\s.]+$/.test(char)) {
            e.preventDefault(); // block invalid input
        }
    });

    // Optional: also clean pasted text (if user pastes invalid characters)
    $('#firstname, #middlename, #lastname').on('input', function() {
        $(this).val($(this).val().replace(/[^a-zA-Z\s.]/g, ''));
    });
});
</script>
	<script src="includes/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Allow only numbers and limit to 11 digits
    $('#contactNumber').on('input', function() {
        // Remove non-numeric characters
        this.value = this.value.replace(/[^0-9]/g, '');

        // Limit to 11 characters
        if (this.value.length > 11) {
            this.value = this.value.slice(0, 11);
        }
    });
});
</script>
	
	
    <!-- /.control-sidebar -->
    <!-- Visit codeastro.com for more projects -->
    <!-- Main Footer -->
     <footer class="main-footer">
    <strong> &copy; <?php echo date('Y');?> Local Council of Women</a> -</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Developed By</b> <a href="#">LCW</a>
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<?php include('includes/footer.php'); ?>
</body>
</html>
