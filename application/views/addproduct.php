
<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>

  <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4" >
                      
              </h4>

              <!-- Basic Layout & Basic with Icons -->
              <div class="row">
                <!-- Basic Layout -->
                <div class="col-xxl">
                 
                  <div class="card mb-4">
                     
                    <div class="card-header d-flex align-items-center justify-content-between">
                     
                    <h5 class="mb-0"></h5>
                      
                      <small class="text-muted float-end"></small>
                    </div>
                    <div class="card-body">

                      
                      <form  method="post" action="<?php echo site_url('product/add'); ?>">
                        
                       

                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Add product</label>
                          <div class="col-sm-10">
                            <input
                              type="text"
                             
                              name="name"
                              class="form-control phone-mask"
                              placeholder="Enter your Product Name"
                              aria-describedby="basic-default-phone"
                          
                              required
                            />
                           
                          </div>
                        </div>


                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            
                         <button type="submit"  name="submit" class="btn btn-primary"> Submit</button>

                        </div>
                        </div>
                      </form>
                      </div>
                  </div>
                </div>


               
                <!-- ✅ Success Modal -->
                 <?php if ($this->session->flashdata('product_success')): ?>
               
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="successModalLabel">Success</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

     
        <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
  <!-- Tick icon -->
  <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
  </svg>

      <span style="color: green;"> <?= $this->session->flashdata('product_success'); ?></span>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>

    </div>
  </div>
</div>
<!-- ✅ Script to show the modal when page loads -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var successModal = new bootstrap.Modal(document.getElementById('successModal'));
      successModal.show();
    });
  </script>
<?php endif; ?>


        





                      <!-- Basic Layout & Basic with Icons -->
              <div class="row">
                <!-- Basic Layout -->
                <div class="col-xxl">
                 
                  <div class="card mb-4">
                     
                    <div class="card-header d-flex align-items-center justify-content-between">
                     
                    <h5 class="mb-0"></h5>
                      
                      <small class="text-muted float-end"></small>
                    </div>
                    <div class="card-body">
                       

                         <form  method="post" action="<?php echo site_url('units/add'); ?>">
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Units</label>
                          <div class="col-sm-10">
                            <input
                              type="text"
                            
                              name="units"
                              class="form-control phone-mask"
                              placeholder="Enter Units"
                              aria-describedby="basic-default-phone"
                              required
                            />
                           
                          </div>
                        </div>



                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            
                          <button type="submit" name="submit"  class="btn btn-primary">Submit</button>
                         
                        </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>


                <!-- ✅ Success Modal for Units -->
<?php if ($this->session->flashdata('unit_success')): ?>
  <div class="modal fade" id="unitSuccessModal" tabindex="-1" aria-labelledby="unitSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="unitSuccessModalLabel">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
          <!-- Tick icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
          </svg>

          <span style="color: green;"> <?= $this->session->flashdata('unit_success'); ?></span>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>

      </div>
    </div>
  </div>

  <!--  Script to show the modal when page loads -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var unitSuccessModal = new bootstrap.Modal(document.getElementById('unitSuccessModal'));
      unitSuccessModal.show();
    });
  </script>
<?php endif; ?>




                
        

            <!-- / Content -->
 <?php $this->load->view('includes/footer');?>