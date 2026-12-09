<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch all membership types
$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

// Define variables
$membershipType = '';
$reportResult = null;
$totalNull = 0;

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membershipType = $_POST['membershipType'];

    // Get members with NULL or blank status for selected membership type
    $reportQuery = "SELECT * FROM members
                    WHERE membership_type = '$membershipType' 
                    AND (status_mem IS NULL OR status_mem = '')";
    $reportResult = $conn->query($reportQuery);

    // Get total members with NULL or blank status for that membership type
    $totalQuery = "SELECT COUNT(*) AS null_count 
                   FROM members 
                   WHERE (status_mem IS NULL OR status_mem = '') 
                   AND membership_type = '$membershipType'";
    $totalResult = $conn->query($totalQuery);

    if ($totalResult && $totalResult->num_rows > 0) {
        $row = $totalResult->fetch_assoc();
        $totalNull = $row['null_count'];
    }
}
?>

<?php include('includes/header.php'); ?>
<style>
@media print {
    form, .print-button {
        display: none;
    }
}
</style>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <?php include('includes/nav.php'); ?>
  <?php include('includes/sidebar.php'); ?>

  <div class="content-wrapper">
    <?php include('includes/pagetitle.php'); ?>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-keyboard"></i> Total Inactive Report</h3>
              </div>

              <form method="post" action="">
                <div class="card-body">
                  <div class="col-sm-6">
                    <label for="membershipType">Organization</label>
                    <select class="form-control" id="membershipType" name="membershipType" required>
                      <option value="">-- Select Organization --</option>
                      <?php
                      if ($membershipTypesResult) {
                          while ($row = $membershipTypesResult->fetch_assoc()) {
                              $selected = ($membershipType == $row['id']) ? 'selected' : '';
                              echo "<option value='{$row['id']}' $selected>{$row['type']} - {$row['amount']}</option>";
                          }
                      } else {
                          echo "<option>Error loading membership types</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <br>
                  <button type="submit" class="btn btn-success">Generate Report</button>
                </div>
              </form>

              <?php
              // Show total NULL status members
              if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  echo "<div class='card-body'><h5>Total Inactive Members: <strong>{$totalNull}</strong></h5></div>";
              }

              // Show member list
              if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  if ($reportResult && $reportResult->num_rows > 0) {
                      echo '<div class="card-body">';
                      echo '<table class="table table-bordered table-striped">';
                      echo '<thead>
                              <tr>
                                <th>Control Number</th>
                                <th>First Name</th>
                                <th>Middle Name</th>
                                <th>Last Name</th>
                                <th>Contact Number</th>
                                <th>ID Number</th>
                                <th>Address</th>
                                <th>Date of Expiration</th>
                              </tr>
                            </thead><tbody>';

                      while ($row = $reportResult->fetch_assoc()) {
                          echo '<tr>';
                          echo '<td>' . $row['membership_number'] . '</td>';
                          echo '<td>' . $row['firstname'] . '</td>';
                          echo '<td>' . $row['middlename'] . '</td>';
                          echo '<td>' . $row['lastname'] . '</td>';
                          echo '<td>' . $row['contact_number'] . '</td>';
                          echo '<td>' . $row['idnumber'] . '</td>';
                          echo '<td>' . $row['address'] . '</td>';
                          echo '<td>' . (($row['expiry_date'] === null || $row['expiry_date'] == '') ? 'N/A' : $row['expiry_date']) . '</td>';
                          echo '</tr>';
                      }

                      echo '</tbody></table></div>';
                      echo '<div class="card-footer">';
                      echo '<button type="button" class="btn btn-primary print-button" onclick="printReport()"><i class="fas fa-print"></i> Print Report</button>';
                      echo '</div>';
                  } else {
                      echo '<div class="card-body"><p>No members with NULL or blank status found in the database!</p></div>';
                  }
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <aside class="control-sidebar control-sidebar-dark"></aside>

  <footer class="main-footer">
    <strong>&copy; <?php echo date('Y'); ?> Local Council of Women</strong> - All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Developed By</b> <a href="#">LCW</a>
    </div>
  </footer>
</div>

<?php include('includes/footer.php'); ?>

<script>
function printReport() {
    window.print();
}
</script>

</body>
</html>
