<?php $this->load->view('includes/header');?>
<?php $this->load->view('includes/sidebar');?>

<!-- Content wrapper -->
     <div class="content-wrapper">
             <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"></h4>
           <!-- Basic Bootstrap Table -->
              <div class="card" style="width: 100%; height: 90vh;">
                 <div class="card-header">

                 <h5 class="mb-0">Manage Account</h5>

                     <!---session msg for updating staff-->
                      <?php if($this->session->flashdata('success')):?>
                        <p style="color:grey; font-weight:normal; text-align:center;">
                          <?=$this->session->flashdata('success');?>
                          </p>
                          <?php endif; ?>


                          <!--- Session message for error --->
                       <?php if($this->session->flashdata('error')): ?>
                        <p style="color: red; font-weight: normal; text-align: center;">
                        <?= $this->session->flashdata('error'); ?>
                              </p>
                          <?php endif; ?>
                          <!---session msg for updating staff-->
            
             <div class="card-header d-flex align-items-end gap-2 flex-nowrap">
              
                    <!-- From Date -->
            <div style="min-width:160px" >
              <label for="from_date" class="form-label">From</label>
              <input type="date" id="from_date" name="from_date" class="form-control" />
            </div>

            <!-- To Date -->
            <div style="min-width:160px">
              <label for="to_date" class="form-label">To</label>
              <input type="date" id="to_date" name="to_date" class="form-control" />
            </div>

            <!-- Filter Button -->
            <div style="min-width:120px">
              <button type="button" id="filterBtn" class="btn btn-primary w-100" style="margin-top:28px; margin-left:10px;">Filter</button>
            </div>

      
           
                     <form method="get" action="<?= site_url('account/index') ?>" class="d-flex align-items-end gap-2 flex-nowrap ms-auto">

                           <div class="input-group" style="min-width:220px">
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
                                      <button type="submit" class="btn btn-primary" style="margin-top:22px;">Search</button>

                                       <!-- export Button -->
                                       <div style="min-width:120px">
                                        <button type="button" id="accexportBtn" class="btn btn-primary w-80" style="margin-top:20px;">Export</button>
                                         </div>
           
                                       </form>
                                        </div>
                               <div style="display:flex; margin-left:20px;">
                                 <div class="mb-3 row">
                                    <div class="col-md-10">
                                    <label> Total HandCash</label>

                                    <input class="form-control" type="number"  id="totalHandcash" name="" step="0.01" Placeholder="Total Handcash" />
                                    </div>
                                 </div>
                                   
                                 
                                  <div class="mb-3 row">
                                    <div class="col-md-10">
                                    <label> Total Gpay</label>

                                    <input class="form-control" type="number" id="totalGpay" name="" step="0.01" Placeholder="Total Gpay" />
                                    </div>
                                 </div>
                                  
                                 
                                  <div class="mb-3 row">
                                    <div class="col-md-10">
                                    <label> Grand Total</label>

                                    <input class="form-control" type="number" id="grandTotal" name="" step="0.01" Placeholder="Grand total" />
                                    </div>
                                 </div>

                            </div>

                       <div class="table-responsive text-nowrap" style="overflow-x: auto; overflow-y: visible; position: static;">
                    
                          

              
                <div id="recordsTable">  
                <table class="table">
                     <thead>
                      <tr>       
                                <th>ID</th>
                                 
                                <th>Staff Name</th>
                                <th>Mobile</th>
                                <th>FirstCredit Amount</th>
                               
                                <th>Date</th>

                                <th>Product</th>
                                 <th>Unit</th>
                                  <th>Purchased</th>
                                   <th>Balance</th>
                                    <th>Sales</th>

                                <th>Handcash</th>
                                <th>Gpay</th>
                                <th>Total AG</th>

                                <th>Salary</th>
                                <th>Advance</th>
                                <th>Balance Amount</th>
                                <th>Credit Amount</th>
                               
                                <th>Notes</th>
                                <th>Action</th>
                      </tr>
                    </thead>


                    <tbody class="table-border-bottom-0">
                       <?php if (!empty($records)): ?>
                                <?php foreach ($records as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row->id); ?></td>
                                    <td><?= htmlspecialchars($row->name ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row->phone ?? ''); ?></td>
                                     <td><?= htmlspecialchars($row->firstcredit ?? ''); ?></td>
                                    
                                      <td><?= htmlspecialchars($row->date); ?></td>

                                     <td><?= htmlspecialchars($row->product); ?></td>
                                     <td><?= htmlspecialchars($row->unit ?? ''); ?></td>


                                      <td><?= htmlspecialchars($row->purchase); ?></td>
                                      <td><?= htmlspecialchars($row->balance1); ?></td>
                                      <td><?= htmlspecialchars($row->sales); ?></td>
                                  
                                    <td class="handcash"><?= htmlspecialchars($row->handcash); ?></td>
                                    <td class="gpay"><?= htmlspecialchars($row->gpay); ?></td>
                                    <td><?= htmlspecialchars($row->totalag); ?></td>

                                    <td><?= htmlspecialchars($row->salary); ?></td>
                                    <td><?= htmlspecialchars($row->advance); ?></td>
                                    <td><?= htmlspecialchars($row->balance2); ?></td>
                                    
                                     <td><?= htmlspecialchars($row->paidamount); ?></td>
                                
                                   <td><?= htmlspecialchars($row->notes ?? ''); ?></td>
                                    
                                     
                                     <!--credit amount-->
                            <td style="position: relative; z-index: 1000;">
                            <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" >
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                              <a class="dropdown-item" href="<?= site_url('account/edit/'.$row->id) ?>"
                              type="button"
                                class="btn btn-primary"
                                >
                               
                                <i class="bx bx-edit-alt me-1"></i> Edit</a
                             >
                               
                              
                              <a class="dropdown-item" href="<?= site_url('account/delete/'.$row->id) ?>"
                               type="button"
                                class="btn btn-primary"
                                 onclick="return confirm('Are you sure you want to delete this record?');"
                                 >
                                <i class="bx bx-trash me-1"></i> Delete</a>
                          

                              <a class="dropdown-item" href="<?= site_url('account/view/'.$row->id) ?>"
                               type="button"
                                class="btn btn-primary"
                                 >
                                <i class="fa fa-eye me-1"></i> View</a>
                                
                            </div>
                          </div>
                        </td>
                      </tr>              


                                    

  
                      <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">No account records found.</td>
                                </tr>
                            <?php endif; ?>



                            
                        


                   
                    </tbody>
            
                  </table>
                  <!-- Sneat Styled Pagination -->
                     <?php if (!empty($pagination_links)): ?>
                   <div class="mt-3 d-flex justify-content-center">
                    <?= $pagination_links; ?>
                      </div>
                  <?php endif; ?>
                </div>
              </div>
                     </div>
                     </div>


<script>
document.addEventListener('DOMContentLoaded', function() {
  // We'll track which menu was detached
  let detachedMenu = null;
  let originalParent = null;

  // Use event delegation: listen for show event on dropdowns inside table
  document.querySelectorAll('.dropdown').forEach(function(dropdown) {
    dropdown.addEventListener('show.bs.dropdown', function (e) {
      const btn = e.target.closest('.dropdown') || e.target;
      const menu = btn.querySelector('.dropdown-menu');
      if (!menu) return;

      // Store original parent so we can put it back later
      originalParent = menu.parentNode;

      // Calculate where to show the menu in absolute page coordinates
      const btnRect = btn.getBoundingClientRect();
      const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;

      // Detach and append to body
      detachedMenu = menu;
      document.body.appendChild(menu);

      // Position it absolutely
      menu.style.position = 'absolute';
      menu.style.top = (btnRect.bottom + scrollTop) + 'px';
      menu.style.left = (btnRect.left + scrollLeft) + 'px';
      menu.style.zIndex = 9999;
      menu.classList.add('show'); // Ensure Bootstrap styling is applied
    });

    dropdown.addEventListener('hide.bs.dropdown', function (e) {
      if (!detachedMenu) return;
      // Reattach to original parent
      originalParent.appendChild(detachedMenu);
      detachedMenu.style.position = '';
      detachedMenu.style.top = '';
      detachedMenu.style.left = '';
      detachedMenu.style.zIndex = '';
      detachedMenu.classList.remove('show');
      detachedMenu = null;
      originalParent = null;
    });
  });
});
</script>




<script>
  //search filter between two dates for manage account page
$(document).ready(function() {
    $('#filterBtn').click(function() {
        var startDate = $('#from_date').val();
        var endDate = $('#to_date').val();

        if (!startDate || !endDate) {
            alert("Please select both start and end dates.");
            return;
        }

        $.ajax({
            url: '<?php echo site_url("Account/filter_data"); ?>',
            method: 'POST',
            data: { start_date: startDate, end_date: endDate },
            success: function(response) {
                $('#recordsTable table tbody').html(response);
               // console.log('Handcash count:', $('.handcash').length);

                 calculateHandcashTotal();
                 calculateGpayTotal();
                
            },
            error: function() {
                alert('An error occurred while fetching data.');
            }
        });
    });
});
</script>
<script>
    document.getElementById('accexportBtn').addEventListener('click', function () {

    let fromDate = document.getElementById('from_date').value;
    let toDate   = document.getElementById('to_date').value;

    if (!fromDate || !toDate) {
        alert("Please select date range");
        return;
    }

    window.location.href =
        "<?= site_url('account/export_excel'); ?>" +
        "?from_date=" + fromDate +
        "&to_date=" + toDate;
});
</script>



<script>
function calculateHandcashTotal() {

    let total = 0;

    $('#recordsTable table tbody .handcash').each(function () {

        let value = $(this).text().trim();

        // comma remove
        value = value.replace(/,/g, '');

        if (value !== '') {
            total += parseFloat(value) || 0;
        }
    });

    $('#totalHandcash').val(total.toFixed(2));
    updateTotals();
}

</script>
<script>
function calculateGpayTotal() {

    let total = 0;

    $('#recordsTable table tbody .gpay').each(function () {

        let value = $(this).text().trim();

        // comma remove
        value = value.replace(/,/g, '');

        if (value !== '') {
            total += parseFloat(value) || 0;
        }
    });

    $('#totalGpay').val(total.toFixed(2));
    updateTotals();
}

</script>

<script>
function updateTotals() {
    let handcash = parseFloat($('#totalHandcash').val()) || 0;
    let gpay     = parseFloat($('#totalGpay').val()) || 0;

    let grand = handcash + gpay;
    $('#grandTotal').val(grand.toFixed(2));
}
</script>


<!-- /footer -->
 <?php $this->load->view('includes/footer');?>