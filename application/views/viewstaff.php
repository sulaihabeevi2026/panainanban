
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
                      <h5 class="mb-0">View Staff</h5>
                      
                      <small class="text-muted float-end"></small>
                     </div>
                    <div class="card-body">


                   <form  method="get" action="<?= site_url('staff/index') ?>">


                       <!-- Staff Image Display -->
<div class="row mb-4">
  <label class="col-sm-2 col-form-label">Image</label>
  <div class="col-sm-10">
    <?php if (!empty($staff->image) && file_exists('./uploads/' . $staff->image)): ?>
      <img src="<?= base_url('uploads/' . $staff->image); ?>" 
           alt="Staff Image" 
           class="img-thumbnail" 
           style="max-width: 50px; height:50; border-radius: 50px;">
    <?php else: ?>
      <p class="text-muted">No image available</p>
    <?php endif; ?>
  </div>
</div>



                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Name</label>
                          <div class="col-sm-10">
                            <input type="text" name="name"  value="<?=$staff->name ?>" class="form-control" id="basic-default-name" placeholder="Name" />
                          </div>
                        </div>
                       
                        
                       
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Phone No</label>
                          <div class="col-sm-10">
                            <input
                              type="number"
                              id="basic-default-phone"
                              name="phone"
                               value="<?=$staff->phone?>"
                              class="form-control phone-mask"
                              placeholder="658 799 8941"
                              aria-label="658 799 8941"
                              aria-describedby="basic-default-phone"
                            />
                          </div>
                        </div>


                         <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Aadhar Number</label>
                          <div class="col-sm-10">
                            <input type="number" name="adhar"  value="<?=$staff->adhar ?>" class="form-control" id="basic-default-name" placeholder="Aadhar Number" />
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
                            ><?=$staff->address ?></textarea>
                          </div>
                        </div>
                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            
                          <button  type="submit" class="btn btn-primary">Back</button>
                         
                        </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
        

            <!-- / Content -->
 <?php $this->load->view('includes/footer');?>