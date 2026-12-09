<?php
session_start(); // ✅ Start session
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$response = array('success' => false, 'message' => '');

$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

$membershipsectorQuery = "SELECT id, sector_type FROM tbl_sector";
$membershipsectorResult = $conn->query($membershipsectorQuery);

if (isset($_GET['id'])) {
    $memberId = (int) $_GET['id']; // ✅ Prevent SQL injection

    $fetchMemberQuery = "SELECT * FROM members WHERE id = $memberId";
    $fetchMemberResult = $conn->query($fetchMemberQuery);

    if ($fetchMemberResult->num_rows > 0) {
        $memberDetails = $fetchMemberResult->fetch_assoc();
    } else {
        header("Location: members_list.php");
        exit();
    }
}

function generateUniqueFileName($filename)
{
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $basename = pathinfo($filename, PATHINFO_FILENAME);
    $uniqueName = $basename . '_' . time() . '.' . $ext;
    return $uniqueName;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname      = $conn->real_escape_string($_POST['firstname']);
    $middlename     = $conn->real_escape_string($_POST['middlename']);
    $lastname       = $conn->real_escape_string($_POST['lastname']);
    $dob            = $_POST['dob'];
    $gender         = $conn->real_escape_string($_POST['gender']);
    $contactNumber  = $conn->real_escape_string($_POST['contactNumber']);
    $idnumber       = $conn->real_escape_string($_POST['idnumber']);
    $address        = $conn->real_escape_string($_POST['address']);
    $precintnumber  = $conn->real_escape_string($_POST['precintnumber']);
    $sector         = $conn->real_escape_string($_POST['sector']);
    $beneresib      = $conn->real_escape_string($_POST['beneresib']);
    $membershipType = $conn->real_escape_string($_POST['membershipType']);
    
    // ✅ Calculate Age
    $dobDate = new DateTime($dob);
    $today   = new DateTime();
    $age     = $dobDate->diff($today)->y;
    
    // ✅ Handle Photo
    $photoUpdate = "";
    if (!empty($_FILES['photo']['name'])) {
        $uniquePhotoName = generateUniqueFileName($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/member_photos/' . $uniquePhotoName);
        $photoUpdate = ", photo='$uniquePhotoName'";
    }

    // ✅ Fixed UPDATE query
    $updateQuery = "UPDATE members SET 
        firstname='$firstname',
        middlename='$middlename',
        lastname='$lastname',
        dob='$dob',
        age='$age',
        gender='$gender',
        contact_number='$contactNumber',
        idnumber='$idnumber',
        address='$address',
        precintnumber='$precintnumber',
        sector='$sector',
        beneresib='$beneresib',
        membership_type='$membershipType'
        $photoUpdate
        WHERE id = $memberId";

    if ($conn->query($updateQuery) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Member updated successfully!';
        header("Location: manage_members.php");
        exit();
    } else {
        $response['message'] = 'Error: ' . $conn->error;
    }
}
?>

<?php include('includes/header.php');?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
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

                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-keyboard"></i> Edit Member Details</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                       <form method="post" action="" enctype="multipart/form-data">
					   <input type="hidden" name="member_id" value="<?php echo $id; ?>">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label for="firstname">First Name</label>
                                            <input type="text" class="form-control" id="firstname" name="firstname"
                                                   placeholder="Enter First Name" required value="<?php echo $memberDetails['firstname']; ?>">   
                                        </div>
										<div class="col-sm-6">
                                           <label for="contactNumber">Contact Number</label>
                                            <input type="number" class="form-control" id="contactNumber"
                                                   name="contactNumber" placeholder="Enter contact number" required value="<?php echo $memberDetails['contact_number']; ?>">
                                        </div>
										<div class="col-sm-6">
										 <label for="middlename">Middle Name</label>
                                            <input type="text" class="form-control" id="middlename" name="middlename"
                                                   placeholder="Enter Middle Name" required value="<?php echo $memberDetails['middlename']; ?>">
                                          
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="dob">Date of Birth</label>
                                            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $memberDetails['dob']; ?>" required>
                                        </div>
                                        <div class="col-sm-3">
                                            <label for="gender">Gender</label>
                                            <select class="form-control" id="gender" name="gender" required>
                                                 <option value="Male" <?php echo ($memberDetails['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                            <option value="Female" <?php echo ($memberDetails['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                            <option value="Other" <?php echo ($memberDetails['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                           <label for="lastname">Last Name</label>
                                            <input type="text" class="form-control" id="lastname" name="lastname"
                                                   placeholder="Enter Last Name" required value="<?php echo $memberDetails['lastname']; ?>">
                                          
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="idnumber">ID Number</label>
                                            <input type="text" class="form-control" id="idnumber" name="idnumber"
                                                   placeholder="Enter ID Number" required value="<?php echo $memberDetails['idnumber']; ?>">
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-sm-6">
                                            <label for="address">Address</label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                   placeholder="Enter Address" required value="<?php echo $memberDetails['address']; ?>">
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="precintnumber">Precint Number</label>
                                            <input type="text" class="form-control" id="precintnumber" name="precintnumber"
                                                   placeholder="Enter Precint Number" required value="<?php echo $memberDetails['precintnumber']; ?>">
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
                                                   placeholder="Enter Benefits Received" required value="<?php echo $memberDetails['beneresib']; ?>">
                                        </div>

                                    </div>


<?php


$selectQuery = "SELECT * FROM members WHERE id = $memberId";
$result = $conn->query($selectQuery);

		
            while ($row = $result->fetch_assoc()) {
				$membershipTypeId = $row['membership_type'];
                $membershipTypeQuery = "SELECT type FROM membership_types WHERE id = $membershipTypeId";
                $membershipTypeResult = $conn->query($membershipTypeQuery);
                $membershipTypeRow = $membershipTypeResult->fetch_assoc();
                $membershipTypeName = ($membershipTypeRow) ? $membershipTypeRow['type'] : 'Unknown';

			}


?>





                                    <div class="row mt-3">
                                    <div class="col-sm-6">
                                        <label for="membershipType" hidden>Organization</label>
                                        <!-- Replace with a dynamic select box populated from the database -->
                                         <input type ="text"class="form-control" hidden id="membershipType" name="membershipType" value ="<?php echo $memberDetails['membership_type'];?>" required>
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


            </div><!--/. container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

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
