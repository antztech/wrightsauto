<?php
$title = 'Appointment';
$description = 'This is a blank page for creating new pages';
?>
<?php include('inc/header.php'); ?>
<!-- Left side column. contains the logo and sidebar -->
<?php include('inc/sidebar.php'); ?>

<?php
if ( isset( $_POST[ 'appointment' ] ) ) {
	$errMsg = '';
	// Get data from FORM
	$appno = strtoupper(uniqid());
	$appdate = $_POST[ 'appdate' ];
	$service = $_POST[ 'service' ];
	$apptime = $_POST[ 'apptime' ];
	$description = $_POST[ 'description' ];
	if ( $service == '' )
		$errMsg = 'Enter service';
	if ( $appno == '' || $appdate == '' )
		$errMsg = 'Enter time and date';
	if ( $errMsg == '' ) {
		try {
			$stmt = $connect->prepare( 'INSERT INTO appointments (appno, appdate, service, apptime, description, customerid) VALUES (:appno, :appdate, :service, :apptime, :description, :customerid)' );
			$stmt->execute( array(
				':appno' => $appno,
				':appdate' => $appdate,
				':service' => $service,
				':apptime' => $apptime,
				':description' => $description,
				':customerid' => $_SESSION['id']
			) );
			$sucMsg = 'Appointment requested.';
			exit;
		} catch ( PDOException $e ) {
			$errMsg = $e->getMessage();
		}
		
	}
}
?>

<!-- Main content -->
<section class="content">

	<div class="box">
		<div class="box-header">
			<h3 class="box-title">
				<?php echo $title; ?>
			</h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			<form action="" name="makeappointment" method="post" enctype="multipart/form-data">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group has-feedback">
							<label>Time</label>
							<input type="time" name="apptime" class="form-control" placeholder="Select Time" required>
							<span class="glyphicon glyphicon-user form-control-feedback"></span>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group has-feedback">
							<label>Date</label>
							<input type="date" name="appdate" id="appdate" class="form-control" placeholder="Select Date" required>
							<span class="glyphicon glyphicon-user form-control-feedback"></span>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<label for="service">Service</label>
						<select name="service" id="service" class="form-control" required>
							<option selected="selected">Select Service</option>
							<option value="Clean Services">Clean Services</option>
							<option value="Repair Parts">Repair Parts</option>
							<option value="Engine Service">Engine Service</option>
							<option value="Painting Service">Painting Service</option>
							<option value="Tire Service">Tire Service</option>
							<option value="Oil Change Service">Oil Change Service</option>
							<option value="Car Battery Service">Car Battery Service</option>
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="issue">Additional Details</label>
							<textarea name="description" class="form-control" rows="3" placeholder="Enter ..." required></textarea>
						</div>
					</div>
				</div>
				<div class="box-footer">
					<button type="submit" name="appointment" class="btn btn-block btn-primary">Make Appointment</button>
				</div>
			</form>
		</div>
	</div>

</section>
<!-- /.content -->
<?php include('inc/footer.php'); ?> include('inc/footer.php'); ?>