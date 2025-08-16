<?php 
	$title = 'All Users'; 
	$description = 'List of all users';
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
						<th>Username</th>
						<th>Name</th>
						<th>Role</th>
						<th>Last Login</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$stmt = $connect->prepare("SELECT * FROM users");
						$stmt->execute();
						$data = $stmt->fetchAll();
						foreach( (array)$data as $row) {
					?>
					<tr>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $row['username']; ?></td>
						<td><?php echo $row['name']; ?></td>
						<td><?php echo $row['role']; ?></td>
						<td><?php echo $row['lastlogin']; ?></td>
						<td>
							<div class="btn-group">
                      			<a href="edituser.php?id=<?php echo $row['id']; ?>" class="btn btn-primary"><i class='fa fa-edit'></i>Edit</a>
                      			<a href="#" class="btn btn-danger"><i class='fa fa-trash'></i>Delete</a>
                      		</div>
						</td>
					</tr>
					<?php }?>
				</tbody>
				<tfoot>
					<tr>
						<th>ID</th>
						<th>Username</th>
						<th>Name</th>
						<th>Role</th>
						<th>Last Login</th>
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