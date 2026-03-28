<!DOCTYPE html>
<html>
<head>
    <title>Read PDF File in Laravel 12</title>
</head>
<body>

<h2>Upload PDF File</h2>

<form action="<?php echo e(route('read.pdf')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <div>
        <label>Select PDF File:</label>
        <input type="file" name="pdf_file" required>
    </div>
    <br>
    <button type="submit">Read PDF</button>
</form>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/pdf/upload.blade.php ENDPATH**/ ?>