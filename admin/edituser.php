<?php
$title = 'Edit User';
$description = 'Update user profile';
?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php
include( 'inc/sidebar.php' );

//Get user by ID
$id = $_GET[ 'id' ];
$stmt = $connect->prepare( 'SELECT * FROM users WHERE id = :id' );
$stmt->execute( array( ':id' => $id ) );
$data = $stmt->fetch( PDO::FETCH_ASSOC );

//Update User Details
if ( isset( $_POST[ 'updatedetails' ] ) ) {
	$name = $_POST[ 'name' ];
	$email = $_POST[ 'email' ];
	$role = $_POST[ 'role' ];
	$errMsg = '';
	$sucMsg = '';

	try {
		$stmt = $connect->prepare( 'UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id' );
		$stmt->execute( array(
			':name' => $name,
			':email' => $email,
			':role' => $role,
			':id' => $id
		) );
		$sucMsg = 'User updated successfully';
		exit;
	} catch ( PDOException $e ) {
		$errMsg = $e->getMessage();
	}
}

//Update User Password
if ( isset( $_POST['changepassword' ] ) ) {
	$password = sha1( $_POST[ 'password' ] );
	$confirmpassword = sha1( $_POST[ 'confirmpassword' ] );
	$errMsg = '';

	if ( $password != $confirmpassword ) {
		$errMsg = 'Passwords DOES NOT Match';
	} else {
		try {
			$stmt = $connect->prepare( 'UPDATE users SET password = :password WHERE id = :id' );
			$stmt->execute( array(
				':password' => $password,
				':id' => $id
			) );
			$sucMsg = 'User password updated successfully';
			exit;
		} catch ( PDOException $e ) {
			$errMsg = $e->getMessage();
		}
	}
}

	?>

	<!-- Main content -->
	<section class="content">
		<?php 
			if(isset($errMsg)){
					echo '<div class="alert alert-danger alert-dismissible">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<h4><i class="icon fa fa-ban"></i> Alert!</h4>'.$errMsg.'</div>';
			}

			if(isset($sucMsg)){
					echo '<div class="alert alert-success alert-dismissible">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<h4><i class="icon fa fa-ban"></i> Alert!</h4>'.$sucMsg.'</div>';
			}
		?>
		<div class="box">
			<div class="box-header">
				<h3 class="box-title">Update User Details</h3>
			</div>
			<!-- /.box-header -->
			<div class="box-body">
				<form role="form" _lpchecked="1" name="updatedetails" method="post">
					<div class="box-body">
						<div class="form-group">
							<label for="username">Username</label>
							<input type="text" value="<?php echo $data['username']; ?>" class="form-control" name="username" id="username" placeholder="Enter Username" autocomplete="off" readonly>
						</div>
					</div>
					<div class="box-body">
						<div class="form-group">
							<label for="username">Name</label>
							<input type="text" value="<?php echo $data['name']; ?>" class="form-control" name="name" id="name" placeholder="Enter Name" autocomplete="off">
						</div>
					</div>
					<div class="box-body">
						<div class="form-group">
							<label for="email">Email address</label>
							<input type="email" value="<?php echo $data['email']; ?>" class="form-control" name="email" id="email" placeholder="Enter Email" autocomplete="off">
						</div>
					</div>
					<div class="box-body">
						<div class="form-group">
							<label for="role">Role</label>
							<select name="role" id="role" class="form-control">
								<option <?php if($data[ 'role']=='admin' ){echo 'selected="selected"';} ?> value="admin">Admin</option>
								<option <?php if($data[ 'role']=='staff' ){echo 'selected="selected"';} ?> value="staff">Staff</option>
							</select>
						</div>
					</div>
					<!-- /.box-body -->

					<div class="box-footer">
						<button type="submit" name="updatedetails" class="btn btn-block btn-primary">SAVE CHANGES</button>
					</div>
				</form>
			</div>
		</div>
		<div class="box">
			<div class="box-header">
				<h3 class="box-title">Update User Password</h3>
			</div>
			<!-- /.box-header -->
			<div class="box-body">
				<form role="form" _lpchecked="2" name="changepassword" enctype="multipart/form-data" method="post">
					<div class="box-body">
						<div class="form-group">
							<label for="password">Password</label>
							<input type="password" class="form-control" name="password" id="password" placeholder="Enter Password" autocomplete="off">
						</div>
					</div>
					<div class="box-body">
						<div class="form-group">
							<label for="confirmpassword">Confirm Password</label>
							<input type="password" class="form-control" name="passwordvarify" id="passwordvarify" placeholder="Enter Password" autocomplete="off">
						</div>
					</div>
				</form>

				<!-- /.box-body -->

				<div class="box-footer">
					<button type="submit" name="changepassword" class="btn btn-block btn-primary">CHANGE PASSWORD</button>
				</div>
				</form>
			</div>
		</div>


	</section>
	<!-- /.content -->
	<?php include('inc/footer.php'); ?>