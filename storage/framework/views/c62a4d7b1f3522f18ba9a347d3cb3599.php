<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penggajian</title>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
</head>

<body>
  <form class="w-50 d-block mx-auto my-5" method="POST" action="<?php echo e(route('signup.send_data')); ?>">
    <?php echo csrf_field(); ?>

    <?php if(Session::get('failed')): ?>
        <div class="alert alert-danger my-3"><?php echo e(Session::get('failed')); ?></div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col">
            <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <div data-mdb-input-init class="form-outline">
                <input type="text" class="form-control" name="first_name" value="<?php echo e(old('first_name')); ?>">
                <label class="form-label">First name</label>
            </div>
        </div>
        <div class="col">
            <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <div data-mdb-input-init class="form-outline">
                <input type="text" class="form-control" name="last_name">
                <label class="form-label">Last name</label>
            </div>
        </div>
    </div>

    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <small class="text-danger"><?php echo e($message); ?></small>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <div data-mdb-input-init class="form-outline mb-4">
        <input type="email" class="form-control" name="email">
        <label class="form-label">Email address</label>
    </div>

    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <small class="text-danger"><?php echo e($message); ?></small>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <div data-mdb-input-init class="form-outline mb-4">
        <input type="password" class="form-control" name="password">
        <label class="form-label">Password</label>
    </div>

    <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Sign up</button>
    <div class="text-center mt-3">
        <a href="<?php echo e(route('home')); ?>">Kembali</a>
    </div>
</form>

    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
</body>

</html>
<?php /**PATH C:\laragon\www\penggajian\resources\views\auth\signup.blade.php ENDPATH**/ ?>