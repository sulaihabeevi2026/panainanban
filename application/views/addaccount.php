<style>
  #notes {
    width: 100%; /* full width of parent */
  }
</style>


<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>

<!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></h4>

              <!-- Basic Layout & Basic with Icons -->
              <div class="row">
                <!-- Basic Layout -->
                <div class="col-xxl">
                  <div class="card mb-4">
                   
                    
                      <div class="card-body">
                                      

                        <form method="post" action="<?=site_url('account/save')?>">
                            <table cellpadding="10">
                              <thead>
                                <tr>  
                                      
                                     <td>
                                       
                                         
                                     
                                      <!--<div class="input-group input-group-merge" style="width:100%; border-right:1px solid #ccc; margin-top:15px;">
                                         
                                         <span id="basic-addon-search31"><i class="bx bx-search"></i></span>-->
                                         <label>Search staff</label>
                                         <input
                                          type="text"
                                          id="staff_name"
                                          name="name"
                                         
                                          autocomplete="off" 
                                         
                                          class="form-control"
                                          placeholder="Staff Search..."
                                            aria-label="Search..."
                                           aria-describedby="basic-addon-search31"
                                           
                                             />
                                            
                                            


                                         </div>
                                           </td>

                                           <td>  
                                      <div class="mb-3 row">
                                     <div class="col-md-10" style="margin-top:18px;">
                                    
                                     <input class="form-control" type="hidden" Placeholder="Staff id" id="staff_id" name="staff_id" /></td>
                                    </div>
                                     </div>

      
                                           <td>
                                           
                                          <div class="mb-3 row" style="margin:20px 10px 0px 20px; width:200px;">
                                              
                                         <label>Phone</label>
                                           <input class="form-control" type="tel" Placeholder="Mobile" id="staff_phone" name="phone" readonly />
                                          
                                            </div></td>


                                             <td>
                                     
                                    <div class="mb-3 row" style="margin-left:15px; margin-top:16px;" >
                                           
                                      <label>First Time Credit Amount</label>
                                    <input style="width:200px;" class="form-control" type="number" Placeholder="0" name="firstcredit" step="0.01" id="famt" />
                                    </div>
                                    </div>
                                  </td> </tr> 
                                          
                                  <thead>
                                            <tr><th>
                                               <h5 class="mb-0">Date</h5></th></tr></thead>
                                               <td>
                                                <div class="mb-3 row">
                                                <div class="col-md-10">
                                                 
                                                <input class="form-control" type="date" Placeholder="2021-06-18" name="date" id="html5-date-input" />
                                               </div>
                                                  </div>
                                                  </td></tr>
                                           


                               <thead>                 
                               <tr>
                                <th> 
                              
                                <h5 class="mb-0">Add Product</h5>
                                </th></tr></thead>
                                <tr>
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Product</label>
                                    <input class="form-control" type="text"
                                     Placeholder="Product" 
                                     name="product" 
                                     id="product_search"  
                                     autocomplete="off"  />
                                    </div>
                                    </div>
                                  </td>                           
                                   
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Unit</label>
                                    <input class="form-control" type="text"
                                     Placeholder="Unit" 
                                     name="unit" 
                                     id="unit_search"  
                                     autocomplete="off"  />
                                    </div>
                                    </div>
                                  </td>                           
                                   
                                  </td> 
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Purchase</label>
                                    <input class="form-control" type="number" Placeholder="Purchased" name="purchase"  step="0.01" id="numb1" />
                                    </div>
                                    </div> 
                                  </td>  
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Balance</label>
                                    <input class="form-control" type="number" Placeholder="Balance" name="balance1" step="0.01" id="numb2" />
                                    </div>
                                    </div>
                                  </td>
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Sales</label>
                                    <input class="form-control" type="number" Placeholder="Sales" name="sales" step="0.01" id="sub2" readonly />
                                    </div>
                                    </div>
                                  </td> 
                                 </tr> 
                           <thead>                 
                               <tr><th> 
                              
                                <h5 class="mb-0"> Sales Amount</h5>
                                </th></tr></thead> 
                                <tr>
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                    <label>HandCash</label>

                                    <input class="form-control" type="number" id="num1" name="handcash" step="0.01" Placeholder="Handcash" />
                                    </div>
                                    </div>
                                  </td>                           
                                   
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Gpay</label>

                                    <input class="form-control" type="number"  id="num2" name="gpay" step="0.01" Placeholder="Gpay"  />
                                    </div>
                                    </div>
                                    </td> 
                                    <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Total AG</label>

                                    <input class="form-control" type="number" id="sum"  name="totalag" step="0.01" Placeholder="Total AG"  />
                                    </div>
                                    </div>
                                    </td>  
                                    </tr> 
                                   <thead>                 
                                   <tr><th><h5 class="mb-0">Salary</h5></th>
                                   <th> <h5 class="mb-0"></h5></th>
                                   <th> <h5 class="mb-0"></h5></th>
                                   
                                   </tr>
                                   </thead> 
                                   <tr>
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Salary</label>
                                    <input class="form-control" type="number" Placeholder="Salary" name="salary" step="0.01" id="number1" />
                                    </div>
                                   </div>
                                   </td>                           
                                   
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Advance</label>
                                    <input class="form-control" type="number" Placeholder="Advance" name="advance" step="0.01" id="number2" />
                                    </div>
                                    </div>
                                  </td> 
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                      <label>Balance</label>
                                    <input class="form-control" type="number" Placeholder="Balance" name="balance2" step="0.01" id="sub"/>
                                    </div>
                                    </div>
                                  </td>  

                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-8">
                                     <label>Credit Amount</label>
                                    <input class="form-control" type="number" Placeholder="Paid Amount" name="paidamount"  id="paidamt" step="0.01"  />
                                    </div>
                                    </div>
                                  </td>  
                                   </tr>


                                   <tr>
                                  <td colspan="2">
                                     <label>Notes</label>
                                    <input class="form-control" type="text" Placeholder="Notes" name="notes"   id="notes" />

                                  </td>  
                                
                                 <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-8">
                                     <label>Old Credit Amount</label>
                                    <input class="form-control" type="number" Placeholder="Test Detail" name="Testdetails"  id="staff_paidamount" step="0.01"  style="margin-top:10px;" />
                                    </div>
                                    </div>
                                  </td> 
                                  
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-8">
                                     <label>Credit Details</label>
                                    <input class="form-control" type="number" Placeholder="Test Detail" name="creditdetails"  id="creditdetails" step="0.01"  style="margin-top:10px;"/>
                                    </div>
                                    </div>
                                  </td>  
                                   </tr>



                       </table>
                     
                          <div class="col-sm-10">
                           <button type="submit" name="submit" class="btn btn-primary ms-3">Submit</button>
                         </div>

                      </form>
                    </div>     
                  </div>
                </div>

                     <!----modal--->
                 <!-- ✅ Success Modal for account -->
<?php if ($this->session->flashdata('account_success')): ?>
  <div class="modal fade" id="AccountSuccessModal" tabindex="-1" aria-labelledby="AccountSuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="AccountSuccessModalLabel">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
          <!-- Tick icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
          </svg>

          <span style="color: green;"> <?= $this->session->flashdata('account_success'); ?></span>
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
      var AccountSuccessModal = new bootstrap.Modal(document.getElementById('AccountSuccessModal'));
      AccountSuccessModal.show();
    });
  </script>
<?php endif; ?>




<script>
$(function() {
    $("#staff_name").autocomplete({
        source: "<?php echo site_url('staff/search_staff'); ?>",
        minLength: 2, // Start searching after 2 characters

          
        
        // This is the crucial part that handles selecting an item
        select: function(event, ui) {
           console.log(ui.item); // see if credit exists
            // ui.item contains the data for the selected item
            // Populate the staff ID field
            $("#staff_id").val(ui.item.id);
            
            // Populate the staff phone field
            $("#staff_phone").val(ui.item.phone);
             $("#staff_paidamount").val(ui.item.creditdetails);
            // Populate the staff creditAmount field
            $("#staff_credit").val(ui.item.credit);
             updateCreditDetails();
        }
    });
});
</script>

 <script>
  $(function () {
    // ✅ Product Autocomplete
    $("#product_search").autocomplete({
      source: function (request, response) {
        $.ajax({
          url: "<?= base_url('product/search'); ?>",
          dataType: "json",
          data: { term: request.term },
          success: function (data) {
            response(data);
          }
        });
      },
       minLength: 0
     }).focus(function() {
        $(this).autocomplete("search", "");
        });

    // ✅ Unit Autocomplete
    $("#unit_search").autocomplete({
      source: function (request, response) {
        $.ajax({
          url: "<?= base_url('units/search'); ?>",
          dataType: "json",
          data: { term: request.term },
          success: function (data) {
            response(data);
          }
        });
      },
      minLength: 0, // change to 0 to allow dropdown on focus with empty input
      select: function(event, ui) {
        $("#unit_search").val(ui.item.value);
        return false;
      }
    }).focus(function() {
      $(this).autocomplete("search", "");
    });
  });



</script>


<!-- Auto-complete subration  scirpt   -->
<script>
$(document).ready(function() {
  function subtractNumbers() {
    const salary = parseFloat($('#numb1').val()) || 0;
    const advance = parseFloat($('#numb2').val()) || 0;
    $('#sub2').val((salary - advance).toFixed(2));
  }

  $('#numb1, #numb2').on('input', subtractNumbers);

  subtractNumbers(); // initial calculation
});
</script>
<!-- Auto-complete addition  scirpt for accounts page  -->
<script>
$(document).ready(function() {
    // Function to calculate and update the total
    function updateTotals() {
        var handcash = parseFloat($('#num1').val()) || 0;
        var gpay = parseFloat($('#num2').val()) || 0;
        var total = handcash + gpay;
        $('#sum').val(total.toFixed(2));
    }

    // Attach event listeners to the input fields
    $('#num1, #num2').on('input', updateTotals);

    // Initial calculation in case there are pre-filled values
    updateTotals();
});
</script>
<!-- Auto-complete subration  scirpt for accounts page  -->
<script>
$(document).ready(function() {
  function subtractNumbers() {
    const salary = parseFloat($('#number1').val()) || 0;
    const advance = parseFloat($('#number2').val()) || 0;
    $('#sub').val((salary - advance).toFixed(2));
  }

  $('#number1, #number2').on('input', subtractNumbers);

  subtractNumbers(); // initial calculation
});
</script>



<script>
$(document).ready(function() {
    // Whenever totalAG (#sum) changes, divide it by 4 and set to salary (#number1)
    function updateSalaryFromTotalAg() {
        var totalAg = parseFloat($('#sum').val()) || 0;
        var salary = totalAg / 4;
        $('#number1').val(salary.toFixed(2)); // Set result to Salary field
    }

    // Trigger when totalAG changes (either manually or automatically)
    $('#sum').on('input', updateSalaryFromTotalAg);

    // Also trigger right after totalAG auto-calculation updates
    $('#num1, #num2').on('input', function() {
        // Wait a tiny moment for total to update
        setTimeout(updateSalaryFromTotalAg, 100);
    });

    // Initial calculation
    updateSalaryFromTotalAg();
});
</script>




<script>
$(document).ready(function() {
    // Function to calculate and update the total
    function updateTotals() {
        var handcash = parseFloat($('#num1').val()) || 0;
        var gpay = parseFloat($('#num2').val()) || 0;
        var total = handcash + gpay;
        $('#sum').val(total.toFixed(2));
    }

    // Attach event listeners to the input fields
    $('#num1, #num2').on('input', updateTotals);

    // Initial calculation in case there are pre-filled values
    updateTotals();
});
</script>



<script>
$(document).ready(function() {
    // Function to calculate and update the total
    function updateTotals() {
        var handcash = parseFloat($('#num1').val()) || 0;
        var gpay = parseFloat($('#num2').val()) || 0;
        var total = handcash + gpay;
        $('#sum').val(total.toFixed(2));
    }

    // Attach event listeners to the input fields
    $('#num1, #num2').on('input', updateTotals);

    // Initial calculation in case there are pre-filled values
    updateTotals();
});
</script>
<script>
$(document).ready(function() {
    // Function to calculate and update the total
    function updateTotals() {
        var handcash = parseFloat($('#num1').val()) || 0;
        var gpay = parseFloat($('#num2').val()) || 0;
        var total = handcash + gpay;
        $('#sum').val(total.toFixed(2));
    }

    // Attach event listeners to the input fields
    $('#num1, #num2').on('input', updateTotals);

    // Initial calculation in case there are pre-filled values
    updateTotals();
});
</script>





<script>

$(document).ready(function() {

  // Set initial famt value to 0 if empty
  if ($('#famt').val() === '') {
    $('#famt').val(0);
  }

  // Function 1: Calculate Balance (Salary - Advance)
  function updateBalance() {
    const salary = parseFloat($('#number1').val()) || 0;
    const advance = parseFloat($('#number2').val()) || 0;
    const balance = salary - advance;

    $('#sub').val(balance.toFixed(2));

    // After updating balance, update the Paid Amount too
    updatePaidAmount();
  }

  // Function 2: Add Balance + Amount Credit → Paid Amount
  function updatePaidAmount() {
    const balance = parseFloat($('#sub').val()) || 0;
    const amountCredit = parseFloat($('#famt').val()) || 0;
    const paidAmount = balance + amountCredit;

    $('#paidamt').val(paidAmount.toFixed(2));

    updateCreditDetails();
  }

  // Event listeners
  
  $('#number1, #number2').on('input', updateBalance);
  $('#famt').on('input', updatePaidAmount);

  // Run both calculations once when the page loads
  updateBalance();
  updatePaidAmount();

});
</script>



<script>
function updateCreditDetails() {
    var paidamt = parseFloat($('#paidamt').val()) || 0;
    var staffamt = parseFloat($('#staff_paidamount').val()) || 0;
    var total = paidamt + staffamt;

    $('#creditdetails').val(total.toFixed(2));
}
</script>
<script>
$(document).ready(function () {
    $('#paidamt').on('input', function () {
        updateCreditDetails();
    });
});
</script>


 <!-- / footer -->
 <?php $this->load->view('includes/footer');?>