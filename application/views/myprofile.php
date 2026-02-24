<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>


  <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Account Settings /</span> Account</h4>

              <div class="row">
                <div class="col-md-12">
                  
                  <div class="card mb-4">
                    <h5 class="card-header">Profile Details</h5>
                    <!-- Account -->
                    <div class="card-body">
                      <div class="d-flex align-items-start align-items-sm-center gap-4">
                      
                    <hr class="my-0" />
                    <div class="card-body">


                    <?php if ($this->session->flashdata('success')): ?>
                     <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                             <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                          <?php endif; ?>

                   <form id="formAccountSettings" method="POST" action="<?= site_url('user/update_profile') ?>">

                        
                        
                          <div  style="display:block;">
                            <label for="email" class="form-label">E-mail</label>
                            <input
                         class="form-control"
                         type="email"
                         id="email"
                         name="email"
                         value="<?= isset($user->email) ? htmlspecialchars($user->email) : '' ?>"
                        placeholder="Enter your email"
                        required
                                       />

                          </div>



                          <div style="display:block;">
  <label for="password" class="form-label">Password</label>
  <input
    class="form-control"
    type="password"
    id="password"
    name="password"
    placeholder="Enter your new password (leave blank to keep current)"
  />
</div>


                          <div style="display:block;">
  <label for="password_confirm" class="form-label">Confirm Password</label>
  <input
    class="form-control"
    type="password"
    id="password_confirm"
    name="password_confirm"
    placeholder="Confirm your new password"
  />
</div>




                         
                          
                          
                        <div class="mt-2">
                          <button type="submit" class="btn btn-primary me-2">Save changes</button>
                          <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                        </div>
                      </form>
                    </div>
                    <!-- /Account -->
                  </div>
                                       
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- / Content -->





   <!-- / Content -->
 <?php $this->load->view('includes/footer');?>