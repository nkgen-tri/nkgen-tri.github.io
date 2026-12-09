<?php
include('includes/config.php');

$selectQuery = "SELECT * FROM members where beneresib != '' AND beneresib != 'N/A' ORDER BY created_at DESC";
$result = $conn->query($selectQuery);


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $membershipType = $_POST['membershipType'];
    $membershipAmount = $_POST['membershipAmount'];

    $insertQuery = "INSERT INTO membership_types (type, amount) VALUES ('$membershipType', $membershipAmount)";
    
    if ($conn->query($insertQuery) === TRUE) {
        $successMessage = 'Membership type added successfully!';
        // header("Location: dashboard.php");
        // exit();
    } else {
        echo "Error: " . $insertQuery . "<br>" . $conn->error;
    }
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
        <div class="row">
        <div class="col-12">

        <div class="card">
          <div class="card-header">
              <h3 class="card-title">Members DataTable</h3>
          </div>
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
while ($row = $result->fetch_assoc()) {
    $expiryDate = !empty($row['expiry_date']) ? strtotime($row['expiry_date']) : null;
    $currentDate = time();

    // Default
    $membershipStatus = 'Inactive';
    $badgeClass = 'badge-secondary';

    // Resign check
    if (!empty($row['status_mem']) && strtolower($row['status_mem']) === 'resign') {
        $membershipStatus = 'Resign';
        $badgeClass = 'badge-warning';
    } elseif ($expiryDate) {
        if ($expiryDate >= $currentDate) {
            $membershipStatus = 'Active';
            $badgeClass = 'badge-success';
        } else {
            $membershipStatus = 'Expired';
            $badgeClass = 'badge-danger';
        }
    }

    // Membership type name
    $membershipTypeName = 'Unknown';
    if (!empty($row['membership_type'])) {
        $membershipTypeId = (int)$row['membership_type'];
        $membershipTypeQuery = "SELECT type FROM membership_types WHERE id = $membershipTypeId LIMIT 1";
        $membershipTypeResult = $conn->query($membershipTypeQuery);
        if ($membershipTypeResult && $membershipTypeResult->num_rows > 0) {
            $membershipTypeRow = $membershipTypeResult->fetch_assoc();
            $membershipTypeName = $membershipTypeRow['type'];
        }
    }

    // Expiry display
    if ($expiryDate === null) {
        $expiryDisplay = "No Expiry Date";
    } else {
        $expiryDateObj = new DateTime($row['expiry_date']);
        $currentDateObj = new DateTime();
        $interval = $currentDateObj->diff($expiryDateObj);
        $daysRemaining = $interval->format('%r%a');

        if ($daysRemaining >= 0) {
            $expiryDisplay = "{$row['expiry_date']}<br><small>{$daysRemaining} days remaining</small>";
        } else {
            $expiryDisplay = "{$row['expiry_date']}<br><small>Expired</small>";
        }
    }

    echo "<tr>
            <td>{$row['membership_number']}</td>
            <td>{$row['firstname']}</td>
            <td>{$row['middlename']}</td>
            <td>{$row['lastname']}</td>
            <td>{$row['contact_number']}</td>
            <td>{$row['idnumber']}</td>
            <td>{$row['address']}</td>
            <td>{$membershipTypeName}</td>
            <td><span class='badge $badgeClass'>$membershipStatus</span></td>
            <td>$expiryDisplay</td>
            <td>
                <a href='memberProfile.php?id={$row['id']}' class='btn btn-info btn-sm'><i class='fas fa-id-card'></i> View</a>
                <a href='edit_member.php?id={$row['id']}' class='btn btn-warning btn-sm'><i class='fas fa-edit'></i> Edit</a>";

    // Show renew only if not resigned
    if ($membershipStatus == 'Resign') {
        echo " <a href='renew.php?id={$row['id']}' class='btn btn-success btn-sm'><i class='fas fa-redo'></i> Renew</a>";
    }


if ($membershipStatus === 'Inactive' || $membershipStatus === 'Expired') {
    // Also covers NULL since default is Inactive
    echo " <a href='renew.php?id={$row['id']}' class='btn btn-success btn-sm'>
              <i class='fas fa-redo'></i> Renew
           </a>";
} elseif ($membershipStatus === 'Active') {
    echo " <button class='btn btn-secondary btn-sm' onclick='ResignMember({$row['id']})'>
              <i class='fas fa-user-slash'></i> Resign
           </button>";
} elseif ($membershipStatus === 'Resign') {
    // No renew/resign for resigned members
}

    echo " <button class='btn btn-danger btn-sm' onclick='deleteMember({$row['id']})'><i class='fas fa-trash'></i> Delete</button>
            </td>
          </tr>";
}
?>
              </tbody>
            </table>
          </div>
        </div>
        
        </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <strong>&copy; <?php echo date('Y');?> Local Council of Women</strong> - All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Developed By</b> <a href="#">LCW</a>
    </div>
  </footer>
</div>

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

<script>
    function deleteMember(id) {
        if (confirm("Are you sure you want to delete this member?")) {
            window.location.href = 'delete_members.php?id=' + id;
        }
    }
</script>


<script>
    function ResignMember(id) {
        if (confirm("Are you sure you want to Resign this member?")) {
            window.location.href = 'resignmem.php?id=' + id;
        }
    }
</script>
</body>
</html>
