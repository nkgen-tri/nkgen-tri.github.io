<?php
include('includes/config.php');




if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}


$response = array('success' => false, 'message' => '');

$membershipTypesQuery = "SELECT * FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);


if (isset($_GET['id'])) {
    $memberId = $_GET['id'];

    $fetchMemberQuery = "SELECT * FROM members WHERE id = $memberId";
    $fetchMemberResult = $conn->query($fetchMemberQuery);

    if ($fetchMemberResult->num_rows > 0) {
        $memberDetails = $fetchMemberResult->fetch_assoc();
    } else {
        header("Location: members_list.php");
        exit();
    }
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membershipTypeId = $_POST['membershipType'];
    $renewDuration = $_POST['extend'];

    $expiryDate = date('Y-m-d', strtotime("+$renewDuration months"));

    $updateMemberQuery = "UPDATE members SET membership_type = $membershipTypeId, expiry_date = '$expiryDate' , status_mem= 'Active' WHERE id = $memberId";
    $updateMemberResult = $conn->query($updateMemberQuery);

   
    $renewDate = date('Y-m-d');
    $insertRenewQuery = "INSERT INTO renew (member_id, renew_date) VALUES ($memberId, '$renewDate')";
    $insertRenewResult = $conn->query($insertRenewQuery);

    if ($updateMemberResult) {
        $response['success'] = true;
        $response['message'] = 'Membership renewed successfully.';
    } else {
        $response['message'] = 'Error updating membership or renewing: ' . $conn->error;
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
                                <h3 class="card-title"><i class="fas fa-keyboard"></i> Renew Membership Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- Visit codeastro.com for more projects -->
                            <!-- form start -->
                            <form method="post" action="">
                            <input type="hidden" name="member_id" value="<?php echo $id; ?>">
                                <div class="card-body">
                                    <div class="row">
                                    <div class="col-sm-6">
                                    <label for="firstname">Full Name</label>
                                    <input type="text" class="form-control" id="firstname" name="firstname"
                                        placeholder="Enter full name" required value="<?php echo $memberDetails['firstname']; ?> <?php echo $memberDetails['middlename']; ?> <?php echo $memberDetails['lastname']; ?>" disabled>
                                </div>
                                        <div class="col-sm-6">
                                            <label for="dob">Membership Number</label>
                                            <input type="text" class="form-control" id="mm" name="mm" value="<?php echo $memberDetails['membership_number']; ?>" disabled>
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
                                    <label for="membershipType" hidden >Organization</label>
                                    <input type ="text"class="form-control" hidden id="membershipType" name="membershipType" value ="<?php echo $memberDetails['membership_type'];?>" required>
                                    
                                     
                               
                                </div>
                                        <div class="col-sm-6">
                                        <label for="extendate">Renew Upto</label>
                                            <select class="form-control" id="extend" name="extend" required>
                                         
                                                <option value="24">2 Years</option>
                                            </select>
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
    <!-- Visit codeastro.com for more projects -->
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

<script>
    $(document).ready(function () {
        function updateTotalAmount() {
            var membershipTypeAmount = parseFloat($('#membershipType option:selected').text().split('-').pop());

            var renewDuration = parseFloat($('#extend').val());

            var totalAmount = membershipTypeAmount * renewDuration;

            $('#totalAmount').val(totalAmount.toFixed(2));
        }

        $('#membershipType, #extend').change(updateTotalAmount);

        updateTotalAmount();
    });
</script>







</body>
</html>
