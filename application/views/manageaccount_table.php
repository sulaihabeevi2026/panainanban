
<div class="content-wrapper">
   
            
                   
<tbody class="table-border-bottom-0">
<?php if (!empty($records)): ?>
    <?php foreach ($records as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row->id); ?></td>
        <td><?= htmlspecialchars($row->staff_name ?? ''); ?></td>
        <td><?= htmlspecialchars($row->staff_phone ?? ''); ?></td>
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
     </tbody>
                    </table>
       <?php else: ?>
                <div class="alert alert-warning text-center m-3">No data found</div>
            <?php endif; ?>
            </div>
        </div>
    </div>
</div>

                


 
            