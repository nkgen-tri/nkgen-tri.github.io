<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

$reportResult = null;
$countResign = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membershipType = $_POST['membershipType'];

    // Fetch all members with "Resign" status
    $reportQuery = "SELECT * FROM members WHERE membership_type = '$membershipType' AND status_mem = 'Resign'";
    $reportResult = $conn->query($reportQuery);

    // Count resign members
    $countQuery = "SELECT COUNT(*) AS totalResign FROM members WHERE membership_type = '$membershipType' AND status_mem = 'Resign'";
    $countResult = $conn->query($countQuery);
    if ($countResult && $countResult->num_rows > 0) {
        $rowCount = $countResult->fetch_assoc();
        $countResign = $rowCount['totalResign'];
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
                <h3 class="card-title"><i class="fas fa-user-times"></i> Total Resigned Member Report</h3>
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
                              echo "<option value='{$row['id']}'>{$row['type']} - {$row['amount']}</option>";
                          }
                      } else {
                          echo "Error: " . $conn->error;
                      }
                      ?>
                    </select>
                  </div>
                  <br>
                  <button type="submit" class="btn btn-success">Generate Report</button>
                </div>
              </form>

              <?php
              if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  echo "<div class='card-body'>";
                  echo "<h5><strong>Total Resigned Members: </strong> {$countResign}</h5>";
                  echo "</div>";

                  if ($reportResult && $reportResult->num_rows > 0) {
                      echo '<div class="card-body">';
                      echo '<table class="table table-bordered table-striped">';
                      echo '<thead>';
                      echo '<tr>';
                      echo '<th>Membership Number</th>';
                      echo '<th>First Name</th>';
                      echo '<th>Middle Name</th>';
                      echo '<th>Last Name</th>';
                      echo '<th>Contact Number</th>';
                      echo '<th>ID Number</th>';
                      echo '<th>Address</th>';
                      echo '<th>Status</th>';
                      echo '</tr>';
                      echo '</thead><tbody>';

                      while ($row = $reportResult->fetch_assoc()) {
                          echo '<tr>';
                          echo '<td>' . htmlspecialchars($row['membership_number']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['firstname']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['middlename']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['lastname']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['contact_number']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['idnumber']) . '</td>';
                          echo '<td>' . htmlspecialchars($row['address']) . '</td>';
                          echo '<td>Resign</td>';
                          echo '</tr>';
                      }

                      echo '</tbody></table>';
                      echo '</div>';
                      echo '<div class="card-footer">';
                      echo '<button type="button" class="btn btn-primary print-button" onclick="printReport()"><i class="fas fa-print"></i> Print Report</button>';
                      echo '</div>';
                  } else {
                      echo '<div class="card-body"><p>No Resigned members found in Database!</p></div>';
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
