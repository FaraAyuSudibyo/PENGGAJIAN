<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Penggajian'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f3f8;
            font-family: "Poppins", sans-serif;
        }
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #1e1e2d;
            color: white;
            padding-top: 30px;
        }
        .sidebar a {
            text-decoration: none;
            padding: 12px 25px;
            display: block;
            color: #d4d4dc;
            font-size: 15px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: #151521;
            color: #fff;
        }
        .content {
            margin-left: 260px;
            padding: 25px;
        }
        .navbar-top {
            background: #fff;
            padding: 12px 20px;
            margin-bottom: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,.1);
        }
    </style>
</head>

<body>

    
    <div class="sidebar">
        <h4 class="text-center mb-4">Penggajian</h4>

        <?php if(auth()->guard()->check()): ?>
            
            <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->is('admin/dashboard') ? 'active' : ''); ?>"><i class="fa fa-home"></i> Dashboard</a>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->is('admin/users*') ? 'active' : ''); ?>"><i class="fa fa-users"></i> Data Karyawan</a>
                <a href="<?php echo e(route('admin.attendances.index')); ?>" class="<?php echo e(request()->is('admin/attendances*') ? 'active' : ''); ?>"><i class="fa fa-calendar-check"></i> Absensi</a>
                <a href="<?php echo e(route('admin.salarys.index')); ?>" class="<?php echo e(request()->is('admin/salarys*') ? 'active' : ''); ?>"><i class="fa fa-money-bill"></i> Gaji</a>
                
                <a href="<?php echo e(route('admin.profils.index')); ?>" class="<?php echo e(request()->is('admin/profils*') ? 'active' : ''); ?>"><i class="fa fa-user"></i> Profil</a>
            <?php endif; ?>

            
            <?php if(Auth::user()->role === 'karyawan'): ?>
                <a href="<?php echo e(route('user.dashboard')); ?>" class="<?php echo e(request()->is('user/dashboard') ? 'active' : ''); ?>"><i class="fa fa-home"></i> Dashboard</a>
                <a href="<?php echo e(route('user.absents.index')); ?>" class="<?php echo e(request()->is('user/absents*') ? 'active' : ''); ?>"><i class="fa fa-calendar-check"></i> Absensi</a>
                <a href="<?php echo e(route('user.transactions.index')); ?>" class="<?php echo e(request()->is('user/transactions*') ? 'active' : ''); ?>"><i class="fa fa-receipt"></i> Slip Gaji</a>
                <a href="<?php echo e(route('user.profils.index')); ?>" class="<?php echo e(request()->is('user/profils*') ? 'active' : ''); ?>"><i class="fa fa-user"></i> Profil</a>
            <?php endif; ?>

            <a href="<?php echo e(route('logout')); ?>" class="text-danger"><i class="fa fa-sign-out"></i> Logout</a>
        <?php endif; ?>

        <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('signup')); ?>" class="text-warning"><i class="fa fa-sign-in"></i> Sign Up</a>
            <a href="<?php echo e(route('login')); ?>" class="text-warning"><i class="fa fa-sign-in"></i> Login</a>
        <?php endif; ?>
    </div>



    
    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center">
            <span>
                <?php if(auth()->guard()->check()): ?>
                    Hi, <?php echo e(Auth::user()->name); ?>

                <?php else: ?>
                    Hi, Guest
                <?php endif; ?>
            </span>
            <small><?php echo e(now()->translatedFormat('d F Y')); ?></small>
        </div>

        <?php echo $__env->yieldContent('content'); ?>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <?php echo $__env->yieldPushContent('script'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\penggajian\resources\views/templates/app.blade.php ENDPATH**/ ?>