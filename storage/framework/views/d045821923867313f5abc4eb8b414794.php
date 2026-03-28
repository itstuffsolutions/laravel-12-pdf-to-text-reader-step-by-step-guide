<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel 12 PDF to Text Reader</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 text-center">

                    <h3 class="mb-4">
                        <i class="fa-solid fa-file-pdf text-danger"></i>
                        Upload PDF File
                    </h3>

                    <form action="<?php echo e(route('read.pdf')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-semibold">Select PDF File:</label>
                            <input type="file" name="pdf_file" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa-solid fa-book-open"></i> Read PDF
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/pdf_upload_file.blade.php ENDPATH**/ ?>