<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <div class="d-flex justify-content-end">
           <a href="<?php echo e(route('admin.attendances.index')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Attendance</h3>
         <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
            <?php $__currentLoopData = $attendanceTrash; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                   
                    <th><?php echo e($key+1); ?></th>
                    
                    <th><?php echo e($attendance['user']['name']); ?></th>
                    <th><?php echo e($attendance['tanggal']); ?></th>
                    <th><?php echo e($attendance['jam_masuk']); ?></th>
                    <th><?php echo e($attendance['jam_keluar']); ?></th>
                    <th><?php echo e($attendance['keterangan']); ?></th>
                    <td class="d-flex">
                        <form action="<?php echo e(route('admin.attendances.restore', $attendance->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                             <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                         <form action="<?php echo e(route('admin.attendances.delete_permanent', $attendance->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                             <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\admin\attendance\trash.blade.php ENDPATH**/ ?>