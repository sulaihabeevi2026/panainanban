
  </style>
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
                     
                    <h5 class="mb-0">Add Details</h5>
                      
                      <small class="text-muted float-end"></small>
                    </div>
                    <div class="card-body">
                       <!---session msg for adding staff-->
                     <?php if ($this->session->flashdata('error')): ?>
                     <div class="alert alert-danger"  style="text-align:center;">
                    <?= $this->session->flashdata('error'); ?>
                       </div>
                       <?php endif; ?>
                       
                       
                          <!---session msg for adding staff-->

                      
                      <form  method="post" action="<?php echo site_url('staff/save'); ?>"  enctype="multipart/form-data">
                        
                          <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Image</label>
                          <div class="col-sm-10">
                            <input type="file" name="image" class="form-control" id="basic-default-name" placeholder="Name" accept=".jpg, .jpeg, .png"/>
                          </div>
                        </div>
                      
                        

                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                          <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" id="basic-default-name" placeholder="Name"   required />
                          </div>
                        </div>
                       
                        
                       
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Phone No</label>
                          <div class="col-sm-10">
                            <input
                              type="tel"
                              id="phone"
                              name="phone"
                              class="form-control phone-mask"
                              placeholder="658 799 8941"
                              aria-label="658 799 8941"
                              pattern="[0-9]{10}"
                              title="Please enter a 10-digit phone number"
                               maxlength="10"

                              aria-describedby="basic-default-phone"
                              required
                            />
                           
                          </div>
                        </div>
                         <div class="row mb-3">
  <label class="col-sm-2 col-form-label" for="adhar">Aadhar Number</label>
  <div class="col-sm-10">
    <input type="text" 
           name="adhar" 
           class="form-control" 
           id="adhar" 
           placeholder="XXXX XXXX XXXX" 
           maxlength="14" 
           pattern="\d{4}\s?\d{4}\s?\d{4}" 
           title="Aadhar number must be exactly 12 digits" 
            />
  </div>
</div>
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-message">Address</label>
                          <div class="col-sm-10">
                            <textarea
                              id="basic-default-message"
                              name="address"
                              class="form-control"
                              placeholder="Your Address Here"
                              aria-label="Hi, Do you have a moment to talk Joe?"
                              aria-describedby="basic-icon-default-message2"
                              
                            ></textarea>
                          </div>
                        </div>

                       
                       
               



                        <div class="row mb-3">
                         
 
                          <div class="col-sm-10">
                            <input
                              type="hidden"
                              id="amount"
                              name="credit"
                              class="form-control phone-mask"
                              placeholder="Credit Amount"
                              

                              aria-describedby="basic-default-phone"
                             
                            />
                           
                          </div>
                        </div>
                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            
                          <button type="submit" class="btn btn-primary">Submit</button>
                         
                        </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>


                <!----modal--->
                 <!-- ✅ Success Modal for Units -->
<?php if ($this->session->flashdata('success')): ?>
  <div class="modal fade" id="SuccessModal" tabindex="-1" aria-labelledby="SuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="SuccessModalLabel">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
          <!-- Tick icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
          </svg>

          <span style="color: green;"> <?= $this->session->flashdata('success'); ?></span>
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
      var SuccessModal = new bootstrap.Modal(document.getElementById('SuccessModal'));
      SuccessModal.show();
    });
  </script>
<?php endif; ?>

        

            <!-- / Content -->
 <?php $this->load->view('includes/footer');?>