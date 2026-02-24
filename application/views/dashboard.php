 <?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>

   

<div class="card" style="max-width: 90%; margin:30px; padding: 10px 20px;">
  <div class="card-body">
    <div id="calendar"></div>
  </div>
</div>

<style>
  #calendar {
    height: 400px; /* adjust this value as needed */
  }
</style>

       
      <?php $this->load->view('includes/footer');?>