<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

$countQuery = "SELECT COUNT(*) as total_types FROM membership_types";
$countResult = $conn->query($countQuery);

$totalCount = ($countResult && $countResult->num_rows > 0)
    ? $countResult->fetch_assoc()['total_types']
    : 0;

function getSystemName()
{
    global $conn;
    $systemNameQuery = "SELECT system_name FROM settings LIMIT 1";
    $systemNameResult = $conn->query($systemNameQuery);

    if ($systemNameResult && $systemNameResult->num_rows > 0) {
        $systemNameRow = $systemNameResult->fetch_assoc();
        return $systemNameRow['system_name'];
    }
    return 'Membership System';
}

function getLogoUrl()
{
    global $conn;
    $logoQuery = "SELECT logo FROM settings LIMIT 1";
    $logoResult = $conn->query($logoQuery);

    if ($logoResult && $logoResult->num_rows > 0) {
        $logoRow = $logoResult->fetch_assoc();
        return $logoRow['logo'];
    }
    return 'dist/img/default-logo.png';
}
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard.php" class="brand-link">
        <img src="<?php echo getLogoUrl(); ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><?php echo getSystemName(); ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>DASHBOARD</p>
            </a>
          </li>
          
          <li class="nav-item has-treeview <?php echo ($current_page == 'add_type.php' || $current_page == 'view_type.php' || $current_page == 'edit_type.php') ? 'menu-open' : ''; ?>">
            <a href="#" class="nav-link <?php echo ($current_page == 'add_type.php' || $current_page == 'view_type.php' || $current_page == 'edit_type.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-th-list"></i>
              <p>
                ORGANIZATION
                <i class="fas fa-angle-left right"></i>
                <!-- <span class="badge badge-info right"><?php echo $totalCount; ?></span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="add_type.php" class="nav-link <?php echo ($current_page == 'add_type.php') ? 'active' : ''; ?>">
                  <i class="fas fa-circle-notch nav-icon"></i>
                  <p>Add New Organization</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="view_type.php" class="nav-link <?php echo ($current_page == 'view_type.php' || $current_page == 'edit_type.php') ? 'active' : ''; ?>">
                  <i class="fas fa-circle-notch nav-icon"></i>
                  <p>Modify Organization</p>
                </a>
              </li>
            </ul>
          </li>
        
          <li class="nav-item">
            <a href="add_members.php" class="nav-link <?php echo ($current_page == 'add_members.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-plus"></i>
              <p>Add Members</p>
            </a>
          </li>


 <li class="nav-item has-treeview <?php echo ($current_page == 'manage_members.php' || $current_page == 'edit_member.php' || $current_page == 'memberProfile.php') ? 'active' : ''; ?>">
            <a href="#" class="nav-link <?php echo ($current_page == 'manage_members.php' || $current_page == 'edit_member.php' || $current_page == 'memberProfile.php') ? 'active' : ''; ?>">
               <i class="nav-icon fas fa-users-cog"></i>
              <p>
                MANAGE MEMBERS
                <i class="fas fa-angle-left right"></i>
                <!-- <span class="badge badge-info right"><?php echo $totalCount; ?></span> -->
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="manage_members.php" class="nav-link <?php echo ($current_page == 'manage_members.php' || $current_page == 'edit_member.php' || $current_page == 'memberProfile.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-users-cog"></i>
                  <p>Modify All Members</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="view_bene.php" class="nav-link <?php echo ($current_page == 'view_bene.php' || $current_page == 'edit_type.php') ? 'active' : ''; ?>">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>Mem. with Benefits Received</p>
                </a>
              </li>
			  <li class="nav-item">
                <a href="view_nobene.php" class="nav-link <?php echo ($current_page == 'view_nobene.php' || $current_page == 'edit_type.php') ? 'active' : ''; ?>">
                <i class="nav-icon fas fa-users-cog"></i>
                  <p>Mem. w/o Benefits Received</p>
                </a>
              </li>
            </ul>
          </li>



<li class="nav-item has-treeview <?php echo (
    $current_page == 'totalnearexpiryreport.php' || 
    $current_page == 'totalmemberreport.php' || 
    $current_page == 'totalactivereport.php' || 
    $current_page == 'totalresignreport.php' || 
    $current_page == 'totalinactivereport.php' || 
    $current_page == 'revenue_report.php'
) ? 'menu-open' : ''; ?>">

  <a href="#" class="nav-link <?php echo (
      $current_page == 'totalnearexpiryreport.php' || 
      $current_page == 'totalmemberreport.php' || 
      $current_page == 'totalactivereport.php' || 
      $current_page == 'totalresignreport.php' || 
      $current_page == 'totalinactivereport.php' || 
      $current_page == 'revenue_report.php'
  ) ? 'active' : ''; ?>">
    <i class="nav-icon fas fa-file-alt"></i>
    <p>
      REPORTS
      <i class="fas fa-angle-left right"></i>
    </p>
  </a>

  <ul class="nav nav-treeview">
    <li class="nav-item">
      <a href="totalnearexpiryreport.php" class="nav-link <?php echo ($current_page == 'totalnearexpiryreport.php') ? 'active' : ''; ?>">
        <i class="far fa-circle nav-icon"></i>
        <p>Near Expiry Report</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="totalmemberreport.php" class="nav-link <?php echo ($current_page == 'totalmemberreport.php') ? 'active' : ''; ?>">
        <i class="far fa-circle nav-icon"></i>
        <p>Total Member Report</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="totalactivereport.php" class="nav-link <?php echo ($current_page == 'totalactivereport.php') ? 'active' : ''; ?>">
        <i class="far fa-circle nav-icon"></i>
       Total Active Member Report
      </a>
    </li>
    <li class="nav-item">
      <a href="totalresignreport.php" class="nav-link <?php echo ($current_page == 'totalresignreport.php') ? 'active' : ''; ?>">
        <i class="far fa-circle nav-icon"></i>
        <p>Resign Member Report</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="totalinactivereport.php" class="nav-link <?php echo ($current_page == 'totalinactivereport.php') ? 'active' : ''; ?>">
        <i class="far fa-circle nav-icon"></i>
        <p>Inactive/Expired Report</p>
      </a>
    </li>
 
  </ul>
</li>


          <li class="nav-item">
            <a href="settings.php" class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-cogs"></i>
              <p>Settings</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="logout.php" class="nav-link">
              <i class="nav-icon fas fa-power-off"></i>
              <p>Logout</p>
            </a>
          </li>

        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
