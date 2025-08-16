<?php
$title = 'Customer Details';
$description = 'View customer details and booking info';
?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php include('inc/sidebar.php'); ?>
<?php
//Get custoemr by ID
$id = $_GET[ 'id' ];
$stmt = $connect->prepare( 'SELECT * FROM customers WHERE id = :id' );
$stmt->execute( array( ':id' => $id ) );
$data = $stmt->fetch( PDO::FETCH_ASSOC );
?>

<!-- Main content -->
<section class="content">

	<div class="row">
		<div class="col-md-8 col-sm-12">
			<div class="box">
				<div class="box-header">
					<h3 class="box-title">
						Bookings
					</h3>
				

				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<table id="example1" class="table table-bordered table-striped">
						<thead>
							<tr>
								<th>ID</th>
								<th>Appointment No.</th>
								<th>Time/Date</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$stmt = $connect->prepare( "SELECT * FROM appointments WHERE customerid = :id" );
							$stmt->execute( array( ':id' => $id ) );
							$data = $stmt->fetchAll();
							foreach ( ( array )$data as $row ) {
								?>
							<tr>
								<td><?php echo $row['id']; ?></td>
								<td><?php echo $row['appno']; ?></td>
								<td><?php echo $row['appdate']; ?> - <?php echo $row['apptime']; ?>
								</td>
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
								<th>Appointment No.</th>
								<th>Time/Date</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
		<div class="col-md-4 col-sm-12">
			<div class="box">
				<div class="box-header">
					<h3 class="box-title">Customer Details</h3>
				</div>
				<!-- /.box-header -->
				<?php
				$custstmt = $connect->prepare( 'SELECT * FROM customers WHERE id = :id' );
				$custstmt->execute( array( ':id' => $id ) );
				$custdata = $custstmt->fetch( PDO::FETCH_ASSOC );
				?>
				<div class="box-body">
					<strong>Name:</strong> <?php echo $custdata['firstname']; ?> <?php echo $custdata['lastname']; ?></br>
					<strong>Address:</strong> <?php echo $custdata['address']; ?>
				</div>
			</div>
		</div>
	</div>

	</div>

</section>
<!-- /.content -->
<?php include('inc/footer.php'); ?>