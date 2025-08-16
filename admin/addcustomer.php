<?php
$title = 'Add Customer';
$description = 'Add a new customer'
?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php
include( 'inc/sidebar.php' );

//Add Customer
if ( isset( $_POST[ 'addnewcustomer' ] ) ) {
	$firstname = $_POST[ 'firstname' ];
	$lastname = $_POST[ 'lastname' ];
	$email = $_POST[ 'email' ];
	$phone = $_POST[ 'phone' ];
	$mobile = $_POST[ 'mobile' ];
	$address = $_POST[ 'address' ];
	$errMsg = '';
	$sucMsg = '';

	if ( $errMsg == '' ) {
		try {
			$stmt = $connect->prepare( 'INSERT INTO customers (firstname, lastname, email, phone, mobile, address) VALUES (:firstname, :lastname, :email, :phone, :mobile, :address)' );
			$stmt->execute( array(
				':firstname' => $firstname,
				':lastname' => $lastname,
				':email' => $email,
				':phone' => $phone,
				':mobile' => $mobile,
				':adress' => $address
			) );
			//$sucMsg = 'Customer added successfully';
			//header('Location: users.php');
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
			<h3 class="box-title">Enter Customer Details</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<form role="form" _lpchecked="1" method="post" enctype="multipart/form-data">
				<div class="box-body">
					<div class="row">
						<div class="col-md-6">
							<div class="box-body">
								<div class="form-group">
									<label for="firstname">Firstname</label>
									<input type="text" class="form-control" name="firstname" id="firstname" placeholder="Enter Firstname" autocomplete="off" required value="">
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="box-body">
								<div class="form-group">
									<label for="lastname">Lastname</label>
									<input type="text" class="form-control" name="lastname" id="lastname" placeholder="Enter Lastname" autocomplete="off" required value="" >
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="box-body">
					<div class="form-group">
						<label for="email">Email</label>
						<input type="email" class="form-control" name="email" id="email" placeholder="Enter Username" autocomplete="off" required value="">
					</div>
				</div>

				<div class="box-body">
					<div class="row">
						<div class="col-md-6">
							<div class="box-body">
								<div class="form-group">
									<label for="phone">Phone</label>
									<input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number" autocomplete="off" required value="">
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="box-body">
								<div class="form-group">
									<label for="mobile">Mobile</label>
									<input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile NUmber" autocomplete="off" value="">
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="box-body">
					<div class="form-group">
						<label for="address">Address</label>
						<textarea class="form-control" name="address" id="address" placeholder="Enter Your Address" autocomplete="off" required value=""></textarea>
					</div>
				</div>

				<!-- /.box-body -->

				<div class="box-footer">
					<button type="submit" name="addnewcustomer" class="btn btn-block btn-primary">Submit</button>
				</div>
			</form>
		</div>
	</div>

</section>
<!-- /.content -->
<?php include('inc/footer.php'); ?>