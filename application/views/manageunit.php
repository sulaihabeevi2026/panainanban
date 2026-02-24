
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
                 <h5 class="mb-0">Manage Product</h5>


                    <form method="get" action="<?= site_url('units/manage') ?>" class="d-flex align-items-center" style="gap: 10px;">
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
           
                
                
                <div class="table-responsive text-nowrap" style="overflow-x: scroll;">
                  <!---session msg for updating staff-->
                      <?php if($this->session->flashdata('success')):?>
                        <p style="color:grey; font-weight:normal; text-align:center;">
                          <?=$this->session->flashdata('success');?>
                          </p>
                          <?php endif; ?>
                          <!---session msg for updating staff-->

                <!-- Staff table -->
                <table class="table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Units</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php if (!empty($unit)): ?>
                            <?php foreach ($unit as $s): ?>
                                <tr>
                                    <td><?= htmlspecialchars($s->id) ?></td>
                                  
                                       
                                    <td><?= htmlspecialchars($s->units) ?></td>
                                    
                                 

                                    
  

                                    
                                </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No staff found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                        
                <!-- Pagination -->
                <?php if (!empty($pagination_links)): ?>
                    <div class="mt-3 d-flex justify-content-center">
                        <?= $pagination_links ?>
                    </div>
                <?php endif; ?>
            
            </div>
        </div>
    </div>

</div>


  

<?php $this->load->view('includes/footer'); ?>
