
<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>

      <!-- Content wrapper -->
     <div class="content-wrapper">

             <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"></h4>
           <!-- Basic Bootstrap Table -->
             
              <div class="card" style= "height: 90%" >
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                 <h5 class="mb-0">Manage Staff</h5>


                    <form method="get" action="<?= site_url('staff/index') ?>" class="d-flex align-items-center" style="gap: 10px;">
                           <div class="input-group">
                            <span class="input-group-text"><i class="bx bx-search"></i></span>
                                <input
                                     type="text"
                                      name="search"
                                       value="<?= htmlentities($_GET['search'] ?? '') ?>"
                                        class="form-control"
                                          placeholder="Search here..."
                                            autocomplete="off"
                                                  />
                                                </div>
                                      <button type="submit" class="btn btn-primary">Search</button>
                                       </form>
                                        </div>
           
                
                
                <div class="table-responsive text-nowrap" style="overflow: visible;">
                  <!---session msg for updating staff-->
                      <?php if($this->session->flashdata('success')):?>
                        <p style="color:grey; font-weight:normal; text-align:center;">
                          <?=$this->session->flashdata('success');?>
                          </p>
                          <?php endif; ?>
                          <!---session msg for updating staff-->
              
                     <table class="table">
                     <thead>
                      <tr>
                        <th>S.No</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Phone</th>
                         
                        <th>Address</th>
                         <th>Actions</th>
                      </tr>
                    </thead>

                    <tbody class="table-border-bottom-0">
                      <?php if (!empty($staff)): ?>
                 
                       <?php foreach ($staff as $s): ?>
                          <tr>
                          <td><?= htmlspecialchars($s->id); ?></td>
                            <td><?= htmlspecialchars($s->image); ?></td>
                             <td><?= htmlspecialchars($s->name); ?></td>
                                <td><?= htmlspecialchars($s->phone); ?></td>
                                  
                                  <td><?= htmlspecialchars($s->address);?></td>
                       <td>
                          <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="<?= site_url('staff/edit/'.$s->id) ?>"
                              type="button"
                                class="btn btn-primary"
                                 >
                                 
                                <i class="bx bx-edit-alt me-1"></i> Edit</a
                              >
                               
                              
                              <a class="dropdown-item" href="<?= site_url('staff/delete/'.$s->id) ?>"
                               type="button"
                                class="btn btn-primary"
                               
                                 >
                                <i class="bx bx-trash me-1"></i> Delete</a>
                          

                              <a class="dropdown-item" href="<?= site_url('staff/view/'.$s->id) ?>"
                               type="button"
                                class="btn btn-primary"
                                 >
                                <i class="fa fa-eye me-1"></i> View</a
                              >
                                
                            </div>
                          </div>
                        </td>
                      </tr>
                      <?php endforeach;?>
                      <?php else:?>
                        <tr><td colspan="6">No staff found</td></tr>
                      <?php endif; ?>  



                     

                   
                    </tbody>
                    


                  </table>
                 <?php if (isset($pagination_links) && !empty($pagination_links)): ?>
    <div class="mt-3 d-flex justify-content-center" >
        <?= $pagination_links; ?>
    </div>
<?php endif; ?>

                 

                </div>
              </div>
            </div>
             


            <!-- / footer -->

        <?php $this->load->view('includes/footer');?>