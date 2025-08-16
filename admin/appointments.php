<?php 
	$title = 'Appointments'; 
	$description = 'View the list of appointments'
?>
<?php include('inc/header.php'); ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php include('inc/sidebar.php'); ?>
  

    <!-- Main content -->
    <section class="content">

      <div class="box">
		<div class="box-header">
			<h3 class="box-title">&nbsp;</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>ID</th>
						<th>Name</th>
						<th>Appointment No.</th>
						<th>Time/Date</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$stmt = $connect->prepare("SELECT * FROM appointments, customers");
						$stmt->execute();
						$data = $stmt->fetchAll();
						foreach( (array)$data as $row) {
					?>
					<tr>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $row['firstname']; ?></td>
						<td><?php echo $row['appno']; ?></td>
						<td><?php echo $row['appdate']; ?> - <?php echo $row['apptime']; ?></td>
						<td><?php echo $row['status']; ?></td>
						<td>
							<div class="btn-group">
                      			<a href="editappointment.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"><i class='fa fa-edit'></i>Edit</a>
                      			<a href="#" class="btn btn-danger"><i class='fa fa-trash'></i>Delete</a>
                      		</div>
						</td>
					</tr>
					<?php }?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Name</th>
						<th>Appointment No.</th>
						<th>Time/Date</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</tfoot>
			</table>
		</div>
		<!-- /.box-body -->
	</div>
	<!-- /.box -->

    </section>
    <!-- /.content -->
  <?php include('inc/footer.php'); ?>