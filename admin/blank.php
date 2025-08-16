<?php 
	$title = 'Blank'; 
	$description = 'This is a blank page for creating new pages';
?>
<?php include('inc/header.php'); ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php include('inc/sidebar.php'); ?>
  

    <!-- Main content -->
    <section class="content">

      <div class="box">
		<div class="box-header">
			<h3 class="box-title"><?php echo $title; ?></h3>
		</div>
		<!-- /.box-header -->
		<div class="box-body">
			Content
		</div>
	</div>

    </section>
    <!-- /.content -->
  <?php include('inc/footer.php'); ?>