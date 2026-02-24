<!-- Footer -->
            <footer class="content-footer footer bg-footer-theme fixed-bottom" >
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                
                  
                 <div class="mb-2 mb-md-0 w-100 text-center">
              
                  <p > © 2025  copywrite by CODESPARK SOFTWARE DEVELOPMENT. All rights reserved.</p>

                  
                </div>
                </div>
             
            </footer>
            <!-- / Footer -->

           
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      
    <!-- / Layout wrapper -->

    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
 
    <script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
   <script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>

    <script src="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')?>"></script>
    

    <script src="<?= base_url('assets/vendor/js/menu.js')?>"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="<?= base_url('assets/vendor/libs/apex-charts/apexcharts.js')?>"></script>

    <!-- Main JS -->
    <script src="<?= base_url('assets/js/main.js')?>"></script>
     

    <!-- Page JS -->
    <script src="<?= base_url('assets/js/dashboards-analytics.js')?>"></script>

   
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!---calender-->
    <!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<!-- Initialize Calendar -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      events: [
        {
          title: 'Sample Event',
          start: '2025-10-20'
        }
      ]
    });

    calendar.render();
  });
</script>

    
  
    <!--logout  popover  -->

<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Find all elements with logout popover
    const logoutTriggers = document.querySelectorAll('[data-bs-toggle="popover"][data-logout="true"]');

    logoutTriggers.forEach(trigger => {
      new bootstrap.Popover(trigger, {
        trigger: 'click'
      });
    });

    // Handle cancel/logout "No" buttons
    document.addEventListener('click', function (e) {
      if (e.target.classList.contains('cancel-logout')) {
        logoutTriggers.forEach(trigger => {
          const instance = bootstrap.Popover.getInstance(trigger);
          if (instance) instance.hide();
        });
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





<script>
  //login authentication
window.onload = function() {
    if (performance.navigation.type === 2) {
        // Back button detected, reload the page to re-check session
        location.reload(true);
    }
};
</script>





    


  </body>
</html>
