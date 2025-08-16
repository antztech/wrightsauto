<?php
include( '../Connections/wrightsautodb.php' );
session_start();
if ( isset( $_SESSION[ 'username' ] ) ) {
	header( "Location: my-appointments.php" );
}

if ( isset( $_POST[ 'register' ] ) ) {
	$errMsg = '';
	// Get data from FORM
	$firstname = $_POST[ 'firstname' ];
	$lastname = $_POST[ 'lastname' ];
	$email = $_POST[ 'email' ];
	$phone = $_POST[ 'phone' ];
	$mobile = $_POST[ 'mobile' ];
	$address = $_POST[ 'address' ];
	$password = sha1( $_POST[ 'password' ] );
	if ( $email == '' )
		$errMsg = 'Enter email';
	if ( $firstname == '' || $lastname == '' )
		$errMsg = 'Enter first and lastname';
	if ( $password == '' )
		$errMsg = 'Enter password';
	if ( $errMsg == '' ) {
		try {
			$stmt = $connect->prepare( 'INSERT INTO customers (firstname, lastname, email, phone, mobile, address, password) VALUES (:firstname, :lastname, :email, :phone, :mobile, :address, :password)' );
			$stmt->execute( array(
				':firstname' => $firstname,
				':lastname' => $lastname,
				':email' => $email,
				':phone' => $phone,
				':mobile' => $mobile,
				':address' => $address,
				':password' => $password
			) );
			$sucMsg = 'Registration successfull. Now you can <a href="login.php">login</a>';
			header( 'Location: register.php?action=joined' );
			exit;
		} catch ( PDOException $e ) {
			$errMsg = $e->getMessage();
		}
		
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Customer Login | Log in</title>
	<!-- Tell the browser to be respo<img src="../dummy/1 (1).jpg" width="852" height="480" alt=""/>, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
	<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
	<!-- Ionicons -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
	<!-- Theme style -->
	<link rel="stylesheet" href="dist/css/AdminLTE.min.css">
	<!-- iCheck -->
	<link rel="stylesheet" href="plugins/iCheck/square/blue.css">

	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

<body class="hold-transition login-page">
	<div class="login-box">
		<div class="login-logo">
			<a href="#"><b>Wright's Auto</b> Customer</a>
		</div>
		<!-- /.login-logo -->
		<?php
		if ( isset( $errMsg ) ) {
			echo '<div style="color:#FF0000;text-align:center;font-size:17px;">' . $errMsg . '</div>';
		}
		
		if ( isset( $sucMsg ) ) {
			echo '<div style="color:#FF0000;text-align:center;font-size:17px;">' . $errMsg . '</div>';
		}
		?>
		<div class="login-box-body">
			<p class="login-box-msg">Sign in to start your session</p>

			<form action="" name="register" method="post" enctype="multipart/form-data">
				<div class="form-group has-feedback">
					<input type="firstname" name="firstname" class="form-control" placeholder="Firtname" required>
					<span class="glyphicon glyphicon-user form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="lastname" name="lastname" class="form-control" placeholder="Lastname" required>
					<span class="glyphicon glyphicon-user form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="email" name="email" class="form-control" placeholder="Email" required>
					<span class="glyphicon glyphicon-envelope form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
					<span class="glyphicon glyphicon-phone form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="tel" name="mobile" class="form-control" placeholder="Mobile Number" required>
					<span class="glyphicon glyphicon-phone form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="text" name="address" class="form-control" placeholder="Address" required>
					<span class="glyphicon glyphicon-home form-control-feedback"></span>
				</div>
				<div class="form-group has-feedback">
					<input type="password" name="password" class="form-control" placeholder="Password" required>
					<span class="glyphicon glyphicon-lock form-control-feedback"></span>
				</div>
				<div class="row">
					<div class="col-xs-8">

					</div>
					<!-- /.col -->
					<div class="col-xs-4">
						<button type="submit" name="register" class="btn btn-primary btn-block btn-flat">Register</button>
					</div>
					<!-- /.col -->
				</div>
			</form>
			<a href="index.php">I already have a membership</a><br>
		</div>
		<!-- /.login-box-body -->
	</div>
	<!-- /.login-box -->

	<!-- jQuery 2.2.3 -->
	<script src="plugins/jQuery/jquery-2.2.3.min.js"></script>
	<!-- Bootstrap 3.3.6 -->
	<script src="bootstrap/js/bootstrap.min.js"></script>
	<!-- iCheck -->
	<script src="plugins/iCheck/icheck.min.js"></script>
	<script>
		$( function () {
			$( 'input' ).iCheck( {
				checkboxClass: 'icheckbox_square-blue',
				radioClass: 'iradio_square-blue',
				increaseArea: '20%' // optional
			} );
		} );
	</script>
</body>
</html>