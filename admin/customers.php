<?php $title = 'All Customers'; ?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php include('inc/sidebar.php'); ?>


<!-- Main content -->
<section class="content">

	<div class="box">
		<div class="box-header">
			<h3 class="box-title">Data Table With Full Features</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<table id="example1" class="table table-bordered table-striped">
				<thead>
					<tr>
						<th>ID</th>
						<th>Firstname</th>
						<th>Lastname</th>
						<th>Email</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$stmt = $connect->prepare("SELECT * FROM customers");
						$stmt->execute();
						$data = $stmt->fetchAll();
						foreach( (array)$data as $row) {
					?>
					<tr>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $row['firstname']; ?></td>
						<td><?php echo $row['lastname']; ?></td>
						<td><?php echo $row['email']; ?></td>
						<td>
							<div class="btn-group">
                      			<a href="editcustomer.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"><i class='fa fa-edit'></i> Edit</a>
								<a href="viewcustomer.php?id=<?php echo $row['id']; ?>" class="btn btn-success"><i class='fa fa-eye'></i> View</a>
                      			<a href="#" class="btn btn-danger"><i class='fa fa-trash'></i> aDelete</a>
                      		</div>
						</td>
					</tr>
					<?php }?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Firstname</th>
						<th>Lastname</th>
						<th>Email</th>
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