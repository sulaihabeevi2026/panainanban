<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>
<!-- Content wrapper -->
     <div class="content-wrapper">
             <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4"></h4>
           <!-- Basic Bootstrap Table -->
                <div class="card">
                <h5 class="card-header">View Account</h5>
                <div class="table-responsive text-nowrap">

                 <table class="table">
                     <thead>
                      <tr>    
                                 <th>ID</th>
                                <th>Staff Name</th>
                                <th>Mobile</th>
                                <th>FirstCredit</th>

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
                                <th>CreditAmount</th>
                             
                                <th>Notes</th>
                            
                      </tr>
                    </thead>

                 

 
     
                    <tbody class="table-border-bottom-0">
        
          <tr>
            
           <td><?= htmlspecialchars($record->id)?></td>

            <td><?= htmlspecialchars($record->name) ?></td>
          
      
            <td><?= htmlspecialchars($record->phone ?? 'N/A') ?></td>
             <td><?= htmlspecialchars($record->firstcredit) ?></td>
          
      
            <td><?= htmlspecialchars($record->date) ?></td>
          
   
            <td><?= htmlspecialchars($record->product) ?></td>
          
     
            <td><?= htmlspecialchars($record->unit) ?></td>
        
          
            <td><?= htmlspecialchars($record->purchase) ?></td>
          
          
            <td><?= htmlspecialchars($record->balance1) ?></td>
          
      
            <td><?= htmlspecialchars($record->sales) ?></td>
         
          
          
            <td><?= htmlspecialchars($record->handcash) ?></td>
         
         
            <td><?= htmlspecialchars($record->gpay) ?></td>
          

            <td><?= htmlspecialchars($record->totalag) ?></td>
          
     
            <td><?= htmlspecialchars($record->salary) ?></td>
         

            <td><?= htmlspecialchars($record->advance) ?></td>
        

            <td><?= htmlspecialchars($record->balance2) ?></td>
            <td><?= htmlspecialchars($record->notes) ?></td>
           
          </tr>
        </tbody>
      </table>
        

     
      <div class="col-sm-10" style="margin-left:20px; padding:10px;">
      <a href="<?= site_url('account/view_log') ?>" class="btn btn-primary mt-3" >Back</a>
    </div>
  </div>
</div>


<!-- / footer -->
         <?php $this->load->view('includes/footer');?>