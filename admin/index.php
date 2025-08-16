<?php
include( '../Connections/wrightsautodb.php' );
session_start();
if ( isset( $_SESSION[ 'email' ] ) ) {
	header( "Location:dashboard.php" );
}

if ( isset( $_POST[ 'login' ] ) ) {
	$errMsg = '';
	// Get data from FORM
	$username = $_POST[ 'username' ];
	$password = sha1($_POST[ 'password' ]);
	if ( $username == '' )
		$errMsg = 'Enter username';
	if ( $password == '' )
		$errMsg = 'Enter password';
	if ( $errMsg == '' ) {
		try {
			$stmt = $connect->prepare( 'SELECT id, name, username, password, role FROM users WHERE username = :username AND password = :password' );
			$stmt->execute( array(
				':username' => $username,
				':password' => $password
			) );
			$data = $stmt->fetch( PDO::FETCH_ASSOC );
			if ( $data == false ) {
				$errMsg = "User $username not found.";
			} else {
				if ( $password == $data[ 'password' ] ) {
					$_SESSION[ 'id' ] = $data[ 'id' ];
					$_SESSION[ 'name' ] = $data[ 'fullname' ];
					$_SESSION[ 'username' ] = $data[ 'username' ];
					$_SESSION[ 'password' ] = $data[ 'password' ];
					$_SESSION[ 'access' ] = $data[ 'role' ];
					$stmt = $connect->prepare('UPDATE users SET lastlogin = :lastlogin WHERE id = :id');         
					$stmt->execute(array(
						':lastlogin' => date("d-m-Y",time()),
						':id' => $_SESSION[ 'id' ]
				  	));
					header( 'Location: dashboard.php' );
					exit;
				} else
					$errMsg = 'Password not match.';
			}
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
	<title>Admin | Log in</title>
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
			<a href="#"><b>Wright's Auto</b> Admin</a>
		</div>
		<!-- /.login-logo -->
		<?php
		if ( isset( $errMsg ) ) {
			echo '<div style="color:#FF0000;text-align:center;font-size:17px;">' . $errMsg . '</div>';
		}
		?>
		<div class="login-box-body">
			<p class="login-box-msg">Sign in to start your session</p>

			<form action="<?php //echo $loginFormAction; ?>" name="login" method="post" enctype="multipart/form-data">
				<div class="form-group has-feedback">
					<input type="text" name="username" class="form-control" placeholder="Username" required>
					<span class="glyphicon glyphicon-envelope form-control-feedback"></span>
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
						<button type="submit" name="login" class="btn btn-primary btn-block btn-flat">Sign In</button>
					</div>
					<!-- /.col -->
				</div>
			</form>
			<a href="#">I forgot my password</a><br>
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