<?php $__env->startSection('content'); ?>
    <style>
        .profile-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .profile-card:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .profile-image {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1976d2;
            background: #e9f3ff;
        }

        .btn-blue {
            background: #1976d2;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-blue:hover {
            background: #0c57a4;
            color: white;
        }

        label {
            font-weight: 600;
            color: #0b3879;
        }

        .value {
            font-size: 16px;
            font-weight: 500;
            color: #333;
        }
    </style>

    <div class="container mt-5" style="max-width: 900px;">
        <h3 class="text-center mb-4" style="font-weight:700; color:#0b3879;">Profil Saya</h3>

        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>

        <div class="profile-card d-flex gap-5 align-items-start flex-wrap">

            
            <div class="text-center" style="width:250px;">
                <img src="<?php echo e(asset('storage/' . $user->foto_profil)); ?>" class="profile-image mb-3">

                <a href="<?php echo e(route('user.profils.edit', $user->id)); ?>" class="btn btn-blue w-100 btn-sm mt-2">
                    Edit Foto Profile
                </a>
            </div>

            
            <div style="flex:1;">
                <div class="mb-3">
                    <label>Nama</label>
                    <div class="value"><?php echo e($user->name); ?></div>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <div class="value"><?php echo e($user->email); ?></div>
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <div class="value"><?php echo e($user->role); ?></div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/user/profil/index.blade.php ENDPATH**/ ?>