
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
                            <th>Image</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Aadhar</th>
                            <th>Address</th>
                            <th>Total Credit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        <?php if (!empty($staff)): ?>
                            <?php foreach ($staff as $s): ?>
                                <tr>
                                    <td><?= htmlspecialchars($s->id) ?></td>
                                    <td>
                                        <?php if (!empty($s->image) && file_exists(FCPATH . 'uploads/' . $s->image)): ?>
                                            <img src="<?= base_url('uploads/' . htmlspecialchars($s->image, ENT_QUOTES, 'UTF-8')) ?>" 
                                                 alt="<?= htmlspecialchars($s->name, ENT_QUOTES, 'UTF-8') ?>" 
                                                 width="50" height="50"
                                                  style="border-radius: 50%; object-fit: cover;" >
                                        <?php else: ?>
                                            <img src="<?= base_url('assets/images/no-image.png') ?>" alt="No Image" width="40" height="40">
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($s->name) ?></td>
                                    <td><?= htmlspecialchars($s->phone) ?></td>
                                     <td><?= htmlspecialchars($s->adhar) ?></td>
                                    <td><?= htmlspecialchars($s->address) ?></td>
                                   <td><button 
                                            type="button" class="btn btn-secondary check-btn" data-bs-toggle="modal" data-bs-target="#checkModal" data-staff-id="<?= $s->id ?>" style="width:90px;">
                                             Check</button>
                                    </td>


                                    
  

                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="<?= site_url('staff/edit/' . $s->id) ?>">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                                <a class="dropdown-item" href="<?= site_url('staff/delete/' . $s->id) ?>" onclick="return confirm('Are you sure you want to delete this staff?');">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </a>
                                                <a class="dropdown-item" href="<?= site_url('staff/view/' . $s->id) ?>">
                                                    <i class="fa fa-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </td>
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

<!--  Script to show the modal when page loads -->
<!-- Check Modal -->
<div class="modal fade" id="checkModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Check Staff Credit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post" action="<?= site_url('staff/index') ?>">
        <div class="modal-body">

          <!-- Hidden staff id -->
           <div class="mb-3">
            <label class="form-label">ID</label>
            <input type="text" name="staff_id"  id="modal_staff_id" class="form-control">
          </div>
         
          <!-- From Date -->
          <div class="mb-3">
           
            <input type="hidden" name="from_date" class="form-control" value="2025-01-01" readonly>
          </div>

          <!-- To Date -->
          <div class="mb-3">
            
            <input type="hidden" name="to_date" class="form-control" value="<?= date('Y-m-d'); ?>" max="<?= date('Y-m-d'); ?>" readonly>
          </div>

          <!-- Number input -->
          <div class="mb-3">
            <label class="form-label">Credit Amount</label>
            <input type="number" name="number" class="form-control" id="modal_total_paid" readonly>

          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Okay</button>
        </div>
      </form>

    </div>
  </div>
</div>

<script>
$(document).on('click', '.check-btn', function () {

    let staffId = $(this).data('staff-id');

    // clear previous value
    $('#modal_total_paid').val('');
    $('#modal_staff_id').val(staffId);

    $.ajax({
        url: "<?= site_url('Account/get_total_paidamount'); ?>",
        type: "POST",
        dataType: "json",
        data: { staff_id: staffId },
        success: function (res) {
            $('#modal_total_paid').val(res.total);
        },
        error: function () {
            $('#modal_total_paid').val(0);
        }
    });

});
</script>


  

<?php $this->load->view('includes/footer'); ?>
