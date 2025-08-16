<?php 
	$title = 'Add User'; 
	$description = 'Add new user';
?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php 
	include('inc/sidebar.php'); 
	
	//Add User
	if(isset($_POST['addnewuser'] )){
		$username = $_POST['username'];
		$name = $_POST['name'];
		$email = $_POST['email'];
		$role = $_POST['role'];
		$password = sha1($_POST['password']);
		$errMsg = '';
		
		if($errMsg == ''){
			try{
				$stmt = $connect->prepare('INSERT INTO users (username, name, email, password, access) VALUES (:username, :name, :email, :password, :role)');
				$stmt->execute(array(
					':username' => $username,
					':name' => $name,
					':email' => $email,
					':password' => $password,
					':role' => $role
					));
				//header('location:index.php');
				exit;
			}catch(PDOException $e) {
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
			?>
	<div class="box">
		<div class="box-header">
			<h3 class="box-title">Enter User Details</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<form role="form" _lpchecked="1" method="post" name="adduser" enctype="multipart/form-data">
				<div class="box-body">
					<div class="form-group">
						<label for="username">Username</label>
						<input type="text" class="form-control" name="username" id="username" placeholder="Enter Username" autocomplete="off" required>
					</div>
				</div>
				<div class="box-body">
					<div class="form-group">
						<label for="name">Name</label>
						<input type="" class="form-control" name="name" id="name" placeholder="Enter Name" autocomplete="off" required>
					</div>
				</div>
				<div class="box-body">
					<div class="form-group">
						<label for="email">Email address</label>
						<input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" autocomplete="off" required>
					</div>
				</div>
				<div class="box-body">
					<div class="form-group">
						<label for="role">Role</label>
						<select name="role" id="role" class="form-control" required>
						<option selected="selected">Select Role</option>
						<option value="admin">Administrator</option>
						<option value="staff">Staff</option>
						</select>
					</div>
				</div>
				
				<div class="box-body">
					<div class="form-group">
						<label for="password">Password</label>
						<input type="password" class="form-control" name="password" id="password" placeholder="Enter Password" autocomplete="off" required>
					</div>
				</div>

				<!-- /.box-body -->

				<div class="box-footer">
					<button type="submit" name="addnewuser" class="btn btn-block btn-primary">Submit</button>
				</div>
			</form>
		</div>
	</div>

</section>
<!-- /.content -->
<?php include('inc/footer.php'); ?>