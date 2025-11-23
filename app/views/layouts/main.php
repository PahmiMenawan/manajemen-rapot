<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard'; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . "\\header.php"; ?>
    <!-- Content Wrapper -->
    <div class="container mt-4">
        <?= $content ?>
    </div>
    <?php if ($success = get_flash("success")): ?>
        <script>
            const Success = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Success.fire({
                icon: "success",
                title: "<?= $success ?>"
            });
        </script>
    <?php endif; ?>
    <?php if ($error = get_flash("error")): ?>
        <script>
            const Error = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Error.fire({
                icon: "error",
                title: "<?= $error ?>"
            });
        </script>
    <?php endif; ?>
</body>

</html>