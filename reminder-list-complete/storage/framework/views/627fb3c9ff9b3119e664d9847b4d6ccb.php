<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | ReminderList</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4f46e5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
        }
        .auth-header {
            background: linear-gradient(135deg, #1e1b4b, #4f46e5);
            padding: 30px;
            text-align: center;
        }
        .auth-header h2 { color: #fff; font-weight: 800; }
        .auth-header p { color: #c7d2fe; font-size: .9rem; }
        .auth-body { padding: 30px; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 .2rem rgba(79,70,229,.25); }
        .btn-primary { background: #4f46e5; border-color: #4f46e5; font-weight: 600; }
        .btn-primary:hover { background: #3730a3; border-color: #3730a3; }
        .form-label { font-weight: 600; font-size: .88rem; color: #374151; }
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <!-- Toast -->
            <div class="toast-container">
                <?php if(session('toast_success')): ?>
                <div class="toast align-items-center text-bg-success border-0 show" role="alert">
                    <div class="d-flex">
                        <div class="toast-body"><i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('toast_success')); ?></div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="auth-card">
                <?php echo $__env->yieldContent('content'); ?>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.toast').forEach(t => {
        setTimeout(() => bootstrap.Toast.getOrCreateInstance(t).hide(), 4000);
    });
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\reminder-list-complete\resources\views/layouts/auth.blade.php ENDPATH**/ ?>