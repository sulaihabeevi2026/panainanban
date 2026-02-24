

<div class="content-wrapper">
   

        <div class="card">
            
            <div class="table-responsive text-nowrap">
                <?php if (!empty($records)): ?>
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
                                <th>Credit Details</th>
								<th>Notes</th>
                               
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php foreach ($records as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row->id); ?></td>
                                    <td><?= htmlspecialchars($row->name); ?></td>
                                    <td><?= htmlspecialchars($row->phone); ?></td>
                                    <td><?= htmlspecialchars($row->firstcredit ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row->date); ?></td>
                                    <td><?= htmlspecialchars($row->product); ?></td>
                                    <td><?= htmlspecialchars($row->unit ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row->purchase); ?></td>
                                    <td><?= htmlspecialchars($row->balance1); ?></td>
                                    <td><?= htmlspecialchars($row->sales); ?></td>
                                    <td><?= htmlspecialchars($row->handcash); ?></td>
                                    <td><?= htmlspecialchars($row->gpay); ?></td>
                                    <td><?= htmlspecialchars($row->totalag); ?></td>
                                    <td><?= htmlspecialchars($row->salary); ?></td>
                                    <td><?= htmlspecialchars($row->advance); ?></td>
                                    <td><?= htmlspecialchars($row->balance2); ?></td>
                                    <td><?= htmlspecialchars($row->paidamount); ?></td>
                                    <td><?= htmlspecialchars($row->creditdetails); ?></td>
                                    <td><?= htmlspecialchars($row->notes ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
						        <tfoot>
                                <tr>
                                  <td colspan="16" style="text-align:right;"><b>Total Paid</b></td>
                                  <td><b><?= htmlspecialchars($total_paid); ?></b></td>
                                  </tr>
                                 </tfoot>
						
                    </table>
                    <?php else: ?>
                       <div class="alert alert-warning text-center m-3">No data found</div>
                    <?php endif; ?>

                  
             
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

