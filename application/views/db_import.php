<!DOCTYPE html>
<html>
<head>
    <title>Import Database</title>
</head>
<body>

<h3>Import Database</h3>

<?php if ($this->session->flashdata('success')) { ?>
    <p style="color:green;">
        <?= $this->session->flashdata('success'); ?>
    </p>
<?php } ?>

<?php if ($this->session->flashdata('error')) { ?>
    <p style="color:red;">
        <?= $this->session->flashdata('error'); ?>
    </p>
<?php } ?>

<form action="<?= base_url('Database/import_process') ?>" method="post" enctype="multipart/form-data">
    <input type="file" name="sql_file" accept=".sql" required>
    <br><br>
    <button type="submit">Import</button>
      <a href="<?= base_url('dashboard') ?>" 
       style="margin-left:15px; padding:6px 12px; background:#6c757d; color:#fff; text-decoration:none; border-radius:4px;">
        Go to Home
      </a>
</form>

</body>
</html>
