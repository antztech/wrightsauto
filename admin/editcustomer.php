<?php $title = 'Edit Customer'; ?>
<?php include('inc/header.php'); ?>
  <!-- Left side column. contains the logo and sidebar -->
  <?php
  include( 'inc/sidebar.php' );

  //Get customer by ID
  $id = $_GET[ 'id' ];
  $stmt = $connect->prepare( 'SELECT * FROM customers WHERE id = :id' );
  $stmt->execute( array( ':id' => $id ) );
  $data = $stmt->fetch( PDO::FETCH_ASSOC );
  ?>
  
  <!-- Main content -->
  <section class="content">
    <div class="box">
      <div class="box-header">
        <h3 class="box-title">Enter Customer Details</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <form role="form" _lpchecked="1">
          <div class="box-body">
            <div class="row">
              <div class="col-md-6">
                <div class="box-body">
                  <div class="form-group">
                    <label for="firstname">Firstname</label>
                    <input type="" class="form-control" name="firstname" id="firstname" placeholder="Enter Firstname" value="<?php echo $data['firstname']; ?>" autocomplete="off" required>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="box-body">
                  <div class="form-group">
                    <label for="lastname">Lastname</label>
                    <input type="" class="form-control" name="lastname" id="lastname" placeholder="Enter Lastname" value="<?php echo $data['lastname']; ?>" autocomplete="off" required>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="Enter Email" value="<?php echo $data['email']; ?>" autocomplete="off" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="box-body">
                  <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number" value="<?php echo $data['phone']; ?>" autocomplete="off" required>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="box-body">
                  <div class="form-group">
                    <label for="mobile">Mobile</label>
                    <input type="tel" class="form-control" name="mobile" id="mobile" placeholder="Enter Mobile NUmber" value="<?php echo $data['mobile']; ?>" autocomplete="off" required>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="box-body">
            <div class="form-group">
              <label for="address">Address</label>
              <textarea class="form-control" name="address" id="address" placeholder="Enter Your Address" value="<?php echo $data['address']; ?>" autocomplete="off" required><?php echo $data['address']; ?></textarea>
            </div>
          </div>
          
          <!-- /.box-body -->
          
          <div class="box-footer">
            <button type="submit" class="btn btn-block btn-primary">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </section>
  <!-- /.content -->
  <?php include('inc/footer.php'); ?>