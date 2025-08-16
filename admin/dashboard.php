<?php $title = 'Dashboard'; ?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php include('inc/sidebar.php'); ?>
<?php
//Count total customers
try {
	$errMsg = '';
	$custstmt = $connect->prepare( 'SELECT COUNT(*) FROM customers' );
	$custstmt->execute();
	$customer = $custstmt->fetchColumn();
	
	$bookstmt = $connect->prepare( 'SELECT COUNT(*) FROM appointments' );
	$bookstmt->execute();
	$bookings = $bookstmt->fetchColumn();
	
	$pendstmt = $connect->prepare( 'SELECT COUNT(*) FROM appointments WHERE status = "pending"' );
	$pendstmt->execute();
	$pending = $pendstmt->fetchColumn();
} catch ( PDOException $e ) {
	$errMsg = $e->getMessage();
}
?>

<!-- Main content -->
<section class="content">
	<?php
	if ( $errMsg!='' ) {
		echo '<div class="alert alert-danger alert-dismissible">
		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
		<h4><i class="icon fa fa-ban"></i> Alert!</h4>'.$errMsg.'</div>';
	}
	?>
	<div class="row">
		<div class="col-md-4 col-sm-12">
			<div class="info-box">
				<!-- Apply any bg-* class to to the icon to color it -->
				<span class="info-box-icon bg-red"><i class="fa fa-star-o"></i></span>
				<div class="info-box-content">
					<span class="info-box-text">Customers</span>
					<span class="info-box-number">
						<?php echo $customer ; ?>
					</span>
				</div>
				<!-- /.info-box-content -->
			</div>
			<!-- /.info-box -->
		</div>
		<div class="col-md-4 col-sm-12">

			<div class="info-box">
				<!-- Apply any bg-* class to to the icon to color it -->
				<span class="info-box-icon bg-aqua"><i class="fa fa-calendar-o"></i></span>
				<div class="info-box-content">
					<span class="info-box-text">Bookings</span>
					<span class="info-box-number">
						<?php echo $bookings; ?>
					</span>
				</div>
				<!-- /.info-box-content -->
			</div>
			<!-- /.info-box -->

		</div>
		<div class="col-md-4 col-sm-12">
			<div class="info-box">
				<!-- Apply any bg-* class to to the icon to color it -->
				<span class="info-box-icon bg-green"><i class="fa fa-bookmark-o"></i></span>
				<div class="info-box-content">
					<span class="info-box-text">Pending</span>
					<span class="info-box-number">
						<?php echo $pending ?>
					</span>
				</div>
				<!-- /.info-box-content -->
			</div>
			<!-- /.info-box -->
		</div>
	</div>
	<div class="box">
		<div class="box-header">
			<h3 class="box-title">&nbsp;</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">

		</div>
	</div>

</section>
<!-- /.content -->
<?php include('inc/footer.php'); ?>