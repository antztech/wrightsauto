<aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo $_SESSION['name']; ?></p>
          <!-- Status -->
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>

      <!-- search form (Optional) -->
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
              <span class="input-group-btn">
                <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
                </button>
              </span>
        </div>
      </form>
      <!-- /.search form -->

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu">
        <li class="header">MENU</li>
        <!-- Optionally, you can add icons to the links -->
		<li><a href="../index.php" target="_blank"><i class="fa fa-link"></i> <span>Visit Site</span></a></li></a></li>
        <li class="<?php if($title=="Dashboard"){echo 'active';} ?>"><a href="dashboard.php"><i class="fa fa-link"></i> <span>Dashboard</span></a></li>
	<li class="<?php if($title=="Appointments"){echo 'active';} ?>"><a href="appointments.php"><i class="fa fa-link"></i> <span>Appointments</span></a></li>
        <li class="treeview <?php if($title=="All Customers" || $title=="Add Customer"){echo 'active';} ?>">
          <a href="#"><i class="fa fa-link"></i> <span>Customers</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="customers.php" <?php if($title=="All Customers"){echo 'class="active"';} ?>>All Customers</a></li>
            <li><a href="addcustomer.php">Add Customer</a></li>
          </ul>
        </li>
		<li class="treeview <?php if($title=="All Users" || $title=="Add User"){echo 'active';} ?>">
          <a href="#"><i class="fa fa-link"></i> <span>Users</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="users.php">All Users</a></li>
            <li><a href="adduser.php">Add User</a></li>
          </ul>
        </li>
	</ul>
      <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
  </aside>
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <?php echo @$title ?>
        <small><?php echo @$description ?></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Level</a></li>
        <li class="active">Here</li>
      </ol>
    </section>
