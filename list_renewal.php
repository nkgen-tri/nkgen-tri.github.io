<?php
include('includes/config.php');

$selectQuery = "SELECT * FROM members WHERE expiry_date IS NULL";
$result = $conn->query($selectQuery);

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}


?>

<?php include('includes/header.php');?>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <?php include('includes/nav.php');?>

 <?php include('includes/sidebar.php');?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    
  <?php include('includes/pagetitle.php');?>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <!-- Visit codeastro.com for more projects -->
        <div class="row">
        
        <div class="col-12">

        <div class="card">
    <div class="card-header">
        <h3 class="card-title">Members DataTable</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
   <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
                <th>Control No.</th>
                <th>Firstname</th>
				<th>Middlename</th>
				<th>Lastname</th>
                <th>Contact</th>
                <th>Idnumber</th>
                <th>Address</th>
                <th>Organization</th>
                <th>Status</th>
				<th>Date of Expiration</th>
               
				<th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php
$counter = 1;
while ($row = $result->fetch_assoc()) {
    $expiryDate = !empty($row['expiry_date']) ? strtotime($row['expiry_date']) : null;
    $currentDate = time();

    // Default status
    $membershipStatus = 'Inactive';
    $badgeClass = 'badge-secondary';

    // Check if member resigned (assuming column 'status' in DB)
    if (isset($row['status_mem']) && strtolower($row['status_mem']) === 'resign') {
        $membershipStatus = 'Resign';
        $badgeClass = 'badge-warning';

    // If expiry date exists
    } elseif ($expiryDate) {
        if ($expiryDate >= $currentDate) {
            $membershipStatus = 'Active';
            $badgeClass = 'badge-success';
        } else {
            $membershipStatus = 'Expired';
            $badgeClass = 'badge-danger';
        }
    }

    // Get membership type name
    $membershipTypeId = $row['membership_type'];
    $membershipTypeQuery = "SELECT type FROM membership_types WHERE id = $membershipTypeId";
    $membershipTypeResult = $conn->query($membershipTypeQuery);
    $membershipTypeRow = $membershipTypeResult->fetch_assoc();
    $membershipTypeName = ($membershipTypeRow) ? $membershipTypeRow['type'] : 'Unknown';

    // Expiry date handling
    if ($expiryDate === null) {
        $expiryDisplay = "No Expiry Date";
    } else {
        $expiryDateObj = new DateTime($row['expiry_date']);
        $currentDateObj = new DateTime();
        $daysRemaining = $currentDateObj->diff($expiryDateObj)->days;

        if ($expiryDate >= $currentDate) {
            $expiryDisplay = "{$row['expiry_date']}<br><small>{$daysRemaining} days remaining</small>";
        } else {
            $expiryDisplay = "{$row['expiry_date']}<br><small>Expired</small>";
        }
    }

    // Output row
    echo "<tr>";
    echo "<td>{$row['membership_number']}</td>";
    echo "<td>{$row['firstname']}</td>";
    echo "<td>{$row['middlename']}</td>";
    echo "<td>{$row['lastname']}</td>";
    echo "<td>{$row['contact_number']}</td>";
    echo "<td>{$row['idnumber']}</td>";
    echo "<td>{$row['address']}</td>";
    echo "<td>{$membershipTypeName}</td>";
    echo "<td><span class='badge $badgeClass'>$membershipStatus</span></td>";
    echo "<td>$expiryDisplay</td>";
    echo "<td>
            <a href='renew.php?id={$row['id']}' class='btn btn-success'>Renew</a>
          </td>";
    echo "</tr>";

    $counter++;
}
?>
        </tbody>
    </table>
</div>

    <!-- /.card-body -->
</div>
<!-- Visit codeastro.com for more projects -->
            <!-- /.card -->
          </div>
          <!-- /.col -->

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

<?php include('includes/footer.php');?>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>

</body>
</html>