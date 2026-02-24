<!-- Menu -->
<style>
/* make the menu item background change on hover */
.menu-item:hover {
  background-color: #696cff; !important;  /* your purple hover color */
  border-radius: 6px; /* optional */
  
}
.menu-item:hover div {
  color: #fff !important;
}

</style>
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="#" class="app-brand-link">
              <img src="<?php echo base_url('assets/img/avatars/9.jpeg');?>" alt class="w-px-40 h-auto rounded-circle" />

                
               <h3 style="margin-top:20px">&nbsp;Panainanban</h3>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">

              <a href="<?=base_url('dashboard')?>" class="menu-link" >
                <i class="menu-icon fa fa-home"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>

            <!-- Customer -->
             <li class="menu-item <?= ($this->uri->segment(1) == 'product' && $this->uri->segment(2) == '')  ? 'active' : '' ?>">  
                <a href="<?=site_url('product');?>" class="menu-link">
                <i class="menu-icon fa-solid fa-bag-shopping mb-2"></i>
                <div data-i18n="Layouts">Add Product/Unit</div>
              </a>
             </li>


             <li class="menu-item <?= ($this->uri->segment(1) == 'product' && $this->uri->segment(2) == 'manage') ? 'active' : '' ?>">
              <a href="<?=site_url('product/manage');?>" class="menu-link">
                <i class="menu-icon fa-solid fa-table mb-2"></i>
                <div data-i18n="Layouts">Manage Product</div>
              </a>
             </li>

             <li class="menu-item <?= ($this->uri->segment(1) == 'units' && $this->uri->segment(2) == 'manage') ? 'active' : '' ?>">
              <a href="<?=site_url('units/manage');?>" class="menu-link">
                <i class="menu-icon fa-solid fa-scale-balanced mb-2"></i>
                <div data-i18n="Layouts">Manage Units</div>
              </a>
             </li>
                                
             <li class="menu-item <?= ($this->uri->segment(1) == 'staff' && $this->uri->segment(2) == 'add') ? 'active' : '' ?>">
              <a href="<?=site_url('staff/add');?>" class="menu-link">
                <i class="menu-icon fa fa-user mb-2"></i>
                <div data-i18n="Layouts">Add Staff</div>
              </a>
             </li>


               <li class="menu-item <?= ($this->uri->segment(1) == 'staff' && $this->uri->segment(2) == 'index') ? 'active' : '' ?>">
              <a href="<?=site_url('staff/index')?>" class="menu-link ">
                <i class="menu-icon fa fa-users mb-2"></i>
                <div data-i18n="Layouts">Manage Staff</div>
              </a></li>

              <li class="menu-item <?= ($this->uri->segment(1) == 'account' && $this->uri->segment(2) == 'add') ? 'active' : '' ?>">

              <a href="<?=site_url('account/add')?>" class="menu-link ">
                <i class="menu-icon fa fa-book mb-2"></i>
                <div data-i18n="Layouts">Accounts</div>
              </a></li>
              <li class="menu-item <?= ($this->uri->segment(1) == 'account' && $this->uri->segment(2) == 'index')  ? 'active' : '' ?>">
              <a href="<?=base_url('manageaccount')?>" class="menu-link ">
                <i class="menu-icon fa fa-clipboard-list mb-2"></i>
                <div data-i18n="Layouts">Manage Account</div>
              </a></li>

              <li class="menu-item <?= ($this->uri->segment(1) == 'report' && $this->uri->segment(2) == 'add') ? 'active' : '' ?>">
              <a href="<?=base_url('report/add')?>" class="menu-link ">
                <i class="menu-icon fa-solid fa-folder-open mb-2"></i>
                <div data-i18n="Layouts"> Report</div>
              </a></li>


              
              <li class="menu-item <?= ($this->uri->segment(1) == 'report' && $this->uri->segment(2) == 'add') ? 'active' : '' ?>">
              <a href="<?= base_url('Database/export') ?>" class="menu-link ">
                <i class="menu-icon fa fa-cloud-download mb-2"></i>
                <div data-i18n="Layouts"> Export</div>
              </a></li>

              <li class="menu-item <?= ($this->uri->segment(1) == 'report' && $this->uri->segment(2) == 'add') ? 'active' : '' ?>">
              <a href="<?= base_url('Database/import') ?>" class="menu-link ">
                <i class="menu-icon fas fa-download mb-2"></i>
                <div data-i18n="Layouts"> Import</div>
              </a></li>
               

                  <li class="menu-item">
                         <a href="javascript:void(0);"
                        id="logoutModalTrigger"
                        class="menu-link">
                           <i class="menu-icon bx bx-power-off"></i>
                         <div>LogOut</div>
                               </a>
                            </li>     
                            
            
            <!---end-->
           </ul>
        </aside>



        <!-- Logout Confirmation Modal -->
          
       <!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to log out?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
       <a href="<?= site_url('auth/logout'); ?>" class="btn btn-primary">Yes, Logout</a>
      </div>
    </div>
  </div>
</div>


        <!--model--->
        <script>
  document.getElementById('logoutModalTrigger').addEventListener('click', function (e) {
    e.preventDefault();
    var logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));
    logoutModal.show();
  });
</script>

        <!-- / Menu -->
         <?php $this->load->view('includes/navbar');?>
         

