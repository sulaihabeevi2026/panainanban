<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/sidebar'); ?>

<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">View Report</h4>

    <!-- Filter Card -->
    <div class="card mb-4">
      <div class="card-body">
        <form id="reportForm">
          <div class="row g-3 align-items-end">

            <!-- Staff Search -->
            <div class="col-md-2">
              <label for="staff_name" class="form-label">Search Staff</label>
              <input type="text" id="staff_name" name="staff_name" class="form-control" placeholder="Search staff..." autocomplete="off" />
              <input type="hidden" id="staff_id" name="staff_id" />
            </div>
            <!-- Total Paid -->
            <div class="col-md-2">
             <label>Total Credit
              <input type="number" id="all_credit" class="form-control" readonly />
            </div>


            <!-- From Date -->
            <div class="col-md-2"  >
              <label for="from_date" class="form-label">From</label>
              <input type="date" id="from_date" name="from_date" class="form-control" />
            </div>

            <!-- To Date -->
            <div class="col-md-2">
              <label for="to_date" class="form-label">To</label>
              <input type="date" id="to_date" name="to_date" class="form-control" />
            </div>

            <!-- Filter Button -->
            <div class="col-md-2">
              <button type="button" id="filterBtn" class="btn btn-primary w-100">Filter</button>
            </div>

           <!-- export Button -->
            <div class="col-md-2">
              <button type="button" id="exportBtn" class="btn btn-primary w-80">Export</button>
            </div>
           
          </div>
        </form>
      </div>
    </div>

    <!-- Report Results -->
    <div id="reportResults"></div>
  </div>
</div>

<script>
$(function() {
  // Staff autocomplete
  $("#staff_name").autocomplete({
    source: "<?= site_url('staff/search_staff'); ?>",
    minLength: 1,
    select: function(event, ui) {
      $("#staff_id").val(ui.item.id);
    }
  });

  // Load report + total paid
  function loadReport(pageUrl = "<?= site_url('Report/get_report'); ?>") {
    var staff_id  = $("#staff_id").val();
    var from_date = $("#from_date").val();
    var to_date   = $("#to_date").val();

    if (!staff_id || !from_date || !to_date) {
      $("#reportResults").html('<p class="text-warning">Please select staff and both dates.</p>');
      $("#all_credit").val(0);
      return;
    }

    // Fetch table
    $.ajax({
      url: pageUrl,
      type: "POST",
      data: { staff_id, from_date, to_date },
      beforeSend: function() { $("#reportResults").html('<p>Loading...</p>'); },
      success: function(data) { $("#reportResults").html(data); },
      error: function(xhr) { $("#reportResults").html('<p class="text-danger">Error loading report.</p>'); }
    });

    // Fetch total paid
    $.ajax({
      url: "<?= site_url('Report/get_total_paid'); ?>",
      type: "POST",
      data: { staff_id, from_date, to_date },
      success: function(res) {
        var data = JSON.parse(res);
        $("#all_credit").val(data.total_paid);
      }
    });
  }

  // Filter between two dates button click
  $("#filterBtn").on('click', function() { loadReport(); });

  // Pagination click
  $("#reportResults").on('click', '.pagination a', function(e) {
    e.preventDefault();
    loadReport($(this).attr('href'));
  });
});
</script>

<script>
  //export button
$("#exportBtn").on('click', function() {
    var staff_id  = $("#staff_id").val();
    var from_date = $("#from_date").val();
    var to_date   = $("#to_date").val();

    if (!staff_id || !from_date || !to_date) {
        alert('Please select staff and both dates.');
        return;
    }

    // Build URL with GET parameters
    var url = "<?= site_url('report/test_excel'); ?>?staff_id=" + staff_id +
              "&from_date=" + from_date +
              "&to_date=" + to_date;

    // Open in new tab (downloads the Excel)
    window.open(url, '_blank');
});
</script>
<?php $this->load->view('includes/footer'); ?>
