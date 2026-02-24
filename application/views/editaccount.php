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
                   <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="mb-0">Edit Account</h5>
                      
                      <small class="text-muted float-end"></small>
                     </div>
                    
                      <div class="card-body">
                        <form method="post" action="<?=site_url('account/update');?>">
                            <input type="hidden" name="id" value="<?=$account->id;?>" />
                            <table cellpadding="10">
                              <thead>
                                <tr>  
                                    
                                       
                                     <td>
                                       <!-- <div class="input-group input-group-merge" style="width:100%; border-right:1px solid #ccc; margin-top:20px;">
                                            <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>-->
                                            <label>Search staff</label>
                                            <input
                                            type="text"
                                            id="staff_name"
                                            name="name"
                                            value="<?=$account->name;?>"
                                            autocomplete="off" 
                                            class="form-control"
                                            placeholder="Staff Search..."
                                            aria-label="Search..."
                                            aria-describedby="basic-addon-search31"
                                            />
                                        </div>
                                    </th>
                                      <th>  
                                      <div class="mb-3 row">
                                     <div class="col-md-10" style="margin-top:18px;">
                                     <!-- Corrected hidden input field with the correct ID -->
                                     <input class="form-control" type="hidden" value="<?=$account->staff_id;?>" id="staff_id" name="staff_id" /></th>
                                    </div>
                                </div>

                                     <td>
                                           
                                          <div class="mb-3 row" style="margin:20px 10px 0px 20px; width:200px;">
                                              
                                           <label>Phone</label>
                                           <input class="form-control" type="tel" Placeholder="Mobile" id="staff_phone"  value="<?=$account->phone;?>" name="phone" readonly />
                                          
                                            </div></td>
                                     <td>
                                     
                                    <div class="mb-3 row" style="margin-left:15px; margin-top:16px;" >
                                           
                                      <label>First Time Credit Amount</label>
                                    <input style="width:200px;" class="form-control" type="number" Placeholder="" name="firstcredit" step="0.01" value="<?=$account->firstcredit;?>" id="famt" />
                                    </div>
                                    </div>
                                  </td> </tr> 
                                   <thead>
                                            <tr><th>
                                               <h5 class="mb-0">Date</h5></th></tr></thead>
                                               <td>
                                                <div class="mb-3 row">
                                                <div class="col-md-10">
                                                 
                                                <input class="form-control" type="date" Placeholder="2021-06-18" name="date" value="<?=$account->date;?>"  id="html5-date-input" />
                                               </div>
                                                  </div>
                                                  </td></tr>
                                           </thead>      
                                
                              <thead>                 
                                <tr>
                                    <th> 
                                        <h5 class="mb-0">Add Product</h5>
                                    </th>
                                </tr>
                              </thead>
                              
                              <tbody>
                                <tr>
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                 <label>Product</label>
                                    <input class="form-control" type="text" Placeholder="Product" value="<?=$account->product;?>" name="product"  id="product_search"  />
                                    </div>
                                    </div>
                                  </td>                           
                                   
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                         <label>Unit</label>
                                    <input class="form-control" type="text" Placeholder="Unit"  value="<?=$account->unit;?>" name="unit" id="unit_search"   />
                                    </div>
                                    </div>
                                  </td> 
                                   <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                         <label>Purchase</label>
                                    <input class="form-control" type="number" Placeholder="Purchased" value="<?=$account->purchase;?>" name="purchase"  step="0.01"   id="numb1" />
                                    </div>
                                    </div> 
                                  </td>  
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10"> 
                                        <label>Balance</label>
                                    <input class="form-control" type="number" Placeholder="Balance" value="<?=$account->balance1;?>" name="balance1" step="0.01" id="numb2" />
                                    </div>
                                    </div>
                                  </td>
                                  <td> 
                                    <div class="mb-3 row">
                                    <div class="col-md-10">
                                        <label>sales</label>
                                    <input class="form-control" type="number" Placeholder="Sales" value="<?=$account->sales;?>" name="sales" step="0.01" id="sub2" readonly />
                                    </div>
                                    </div>
                                  </td> 
                                </tr> 

                                <thead>                 
                                <tr>
                                    <th> 
                                        <h5 class="mb-0">Sales Amount</h5>
                                    </th>
                                </tr>
                                </thead> 

                                <tr>
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                <label>Handcash</label>
                                                <input class="form-control" type="number" id="num1"  value="<?=$account->handcash;?>" name="handcash" step="0.01" Placeholder="Handcash" />
                                            </div>
                                        </div>
                                    </td>                           
                                    
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                 <label>Gpay</label>
                                                <input class="form-control" type="number"  id="num2" value="<?=$account->gpay;?>"  name="gpay" step="0.01" Placeholder="Gpay"  />
                                            </div>
                                        </div>
                                    </td> 
                                    
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                 <label>TotalAg</label>
                                                <input class="form-control" type="number"  id="sum"  name="totalag" value="<?=$account->totalag;?>" step="0.01" Placeholder="Total AG"  />
                                            </div>
                                        </div>
                                    </td> 

                                    <thead>                 
                               <tr><th> 
                              
                                <h5 class="mb-0">Salary</h5>
                                </th></tr></thead> 
                                <tr>
                                    
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                 <label>Salary</label>
                                                <input class="form-control" type="number"  id="number1" name="salary" value="<?=$account->salary;?>" step="0.01" Placeholder="Salary"  />
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                 <label>Advance</label>
                                                <input class="form-control" type="number" id="number2" name="advance" value="<?=$account->advance;?>" step="0.01" Placeholder="Advance" />
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                <label>Balance</label>
                                                <input class="form-control" type="number" id="sub" name="balance2" value="<?=$account->balance2;?>" step="0.01" Placeholder="Pending Amount" />
                                            </div>
                                        </div>
                                    </td>

                                     <td> 
                                        <div class="mb-3 row">
                                            <div class="col-md-10">
                                                 <label>Credit Amount</label>
                                                <input class="form-control" type="number" id="paidamt" name="paidamount" value="<?=$account->balance2;?>" step="0.01" Placeholder="Credit Amount" />
                                            </div>
                                        </div>
                                    </td></tr>
                                    
                               <tr>
                                  <td colspan="2">
                                    
                                    
                                     <label>Notes</label>
                                    <input class="form-control" type="text" Placeholder="Notes" name="notes"  value="<?=$account->notes;?>"   id="notes" />

                                  </td>  


                                   
                                  </tr>

                                     
                            </table>
                            
                            <div class="row" style="margin-left:10px">
                              <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Update</button>
                              </div>
                            </div>
                        </form>
                      </div>
                  </div>
                </div>
              </div>
            </div>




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
  }

  // Event listeners
  $('#number1, #number2').on('input', updateBalance);
  $('#famt').on('input', updatePaidAmount);

  // Run both calculations once when the page loads
  updateBalance();
  updatePaidAmount();

});
</script>





<!-- / footer -->
<?php $this->load->view('includes/footer');?>
