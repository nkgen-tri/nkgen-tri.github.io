<?php
include('includes/config.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$membershipTypesQuery = "SELECT id, type, amount FROM membership_types";
$membershipTypesResult = $conn->query($membershipTypesQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membershipType = $_POST['membershipType'];

    // ✅ Only near expiry (within 30 days)
    $reportQuery = "SELECT * FROM members
                    WHERE membership_type = '$membershipType'
                      AND expiry_date IS NOT NULL
                      AND expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)";
    $reportResult = $conn->query($reportQuery);
}
?>

<?php include('includes/header.php');?>
<style>
    @media print {
        form {
            display: none;
        }
        .print-button {
            display: none;
        }
    }
</style>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <?php include('includes/nav.php');?>
  <?php include('includes/sidebar.php');?>

  <div class="content-wrapper">
    <?php include('includes/pagetitle.php');?>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-keyboard"></i> Near Expiry Member Report</h3>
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
                  if ($reportResult->num_rows > 0) {
                      echo '<div class="card-body">';
                      echo '<table class="table table-bordered table-striped">';
                      echo '<thead>';
                      echo '<tr>
                              <th>Membership Number</th>
                              <th>First Name</th>
                              <th>Middle Name</th>
                              <th>Last Name</th>
                              <th>Contact Number</th>
                              <th>ID Number</th>
                              <th>Address</th>
                              <th>Status</th>
                              <th>Date of Expiry</th>
                            </tr>';
                      echo '</thead>';
                      echo '<tbody>';

                      while ($row = $reportResult->fetch_assoc()) {
                          $expiryDate = !empty($row['expiry_date']) ? strtotime($row['expiry_date']) : null;
                          $currentDate = time();

                          $membershipStatus = 'Inactive';
                          $badgeClass = 'badge-secondary';

                          if (!empty($row['status_mem']) && strtolower($row['status_mem']) === 'resign') {
                              $membershipStatus = 'Resign';
                              $badgeClass = 'badge-warning';
                          } elseif ($expiryDate) {
                              if ($expiryDate >= $currentDate) {
                                  $daysRemaining = floor(($expiryDate - $currentDate) / (60 * 60 * 24));

                                  if ($daysRemaining <= 30) {
                                      $membershipStatus = "Near Expiry ({$daysRemaining} days left)";
                                      $badgeClass = 'badge-info';
                                  } else {
                                      $membershipStatus = 'Active';
                                      $badgeClass = 'badge-success';
                                  }
                              } else {
                                  $membershipStatus = 'Expired';
                                  $badgeClass = 'badge-danger';
                              }
                          }

                          $expiryDisplay = $row['expiry_date'] ?: "No Expiry Date";

                          echo "<tr>
                                  <td>{$row['membership_number']}</td>
                                  <td>{$row['firstname']}</td>
                                  <td>{$row['middlename']}</td>
                                  <td>{$row['lastname']}</td>
                                  <td>{$row['contact_number']}</td>
                                  <td>{$row['idnumber']}</td>
                                  <td>{$row['address']}</td>
                                  <td><span class='badge $badgeClass'>$membershipStatus</span></td>
                                  <td>$expiryDisplay</td>
                                </tr>";
                      }

                      echo '</tbody>';
                      echo '</table>';
                      echo '</div>';

                      echo '<div class="card-footer">';
                      echo '<button type="button" class="btn btn-primary print-button" onclick="printReport()"><i class="fas fa-print"></i> Print Report</button>';
                      echo '</div>';
                  } else {
                      echo '<div class="card-body"><p>No members near expiry found!</p></div>';
                  }
              }
              ?>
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
function printReport() {
    window.print();
}
</script>
</body>
</html>
