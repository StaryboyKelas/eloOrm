
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Spark Admin'); ?></title>

    <!-- SEO Optimization -->
    <meta name="description" content="Spark Admin - Premium Bootstrap 5 Admin Dashboard Template">
    <meta name="author" content="Spark Admin Team">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/images/favicon.ico')); ?>">

    <!-- Local Third-Party Libraries -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/libs/bootstrap/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/libs/bootstrap-icons/bootstrap-icons.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/libs/apexcharts/apexcharts.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/libs/flatpickr/flatpickr.min.css')); ?>">

    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/main.css')); ?>">
</head>

<body>

    <!-- Sidebar Component -->
    <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content Area -->
    <div class="main-wrapper">

        <!-- Top Navbar Component -->
        <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Dashboard Header Banner -->
        <?php echo $__env->yieldContent('pages.header'); ?>

        <!-- Main Content -->
        <?php echo $__env->yieldContent('content'); ?>

        <!-- Footer Component -->
        <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>

    <!-- JavaScript Libraries -->
    <script src="<?php echo e(asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/apexcharts/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('assets/libs/flatpickr/flatpickr.min.js')); ?>"></script>

    <!-- Dashboard Interactions -->
    <script src="<?php echo e(asset('assets/js/dashboard.js')); ?>"></script>

</body>
</html>
<?php /**PATH C:\laragon\www\eloRom\resources\views/layouts/master.blade.php ENDPATH**/ ?>