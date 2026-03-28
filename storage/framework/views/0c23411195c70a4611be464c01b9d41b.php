<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel 12 PDF to Text Reader - Extracted Content</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h3 class="mb-4 text-center">
                        <i class="fa-solid fa-file-lines text-primary"></i>
                        Extracted Text Content
                    </h3>

                    <div class="bg-dark text-light p-3 rounded" style="max-height: 500px; overflow-y: auto;">
                        <pre class="mb-0 text-white"><?php echo e($text); ?></pre>
                    </div>

                    <div class="text-center mt-4">
                        <a href="<?php echo e(url('/upload-pdf')); ?>" class="btn btn-success">
                            <i class="fa-solid fa-upload"></i> Upload Another PDF
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/result.blade.php ENDPATH**/ ?>