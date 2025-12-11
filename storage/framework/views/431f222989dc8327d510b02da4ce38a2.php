<?php $__env->startSection('content'); ?>
    <div class="container my-5">
        <div class="d-flex justify-content-end">
           <a href="<?php echo e(route('admin.salarys.index')); ?>" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah</h3>
         <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Bulan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Aksi</th>
            </tr>
            <?php $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $salary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($key+1); ?></td>
                    
                    <td><?php echo e($salary->user->name ?? '-'); ?></td>
                    <td><?php echo e($salary['bulan']); ?></td>
                    <td>Rp <?php echo e(number_format($salary->gaji_pokok, 0, ',', '.')); ?></td>
                    <td>Rp <?php echo e(number_format($salary->tunjangan_bpjs, 0, ',', '.')); ?></td>
                    <td class="text-danger">Rp <?php echo e(number_format($salary->potongan, 0, ',', '.')); ?></td>
                    <td class="fw-bold text-success">Rp <?php echo e(number_format($salary->total, 0, ',', '.')); ?></td>
                    <td class="d-flex">
                        <form action="<?php echo e(route('admin.salarys.restore', $salary->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                             <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                         <form action="<?php echo e(route('admin.salarys.delete_permanent', $salary->id)); ?>" method="POST">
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

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\admin\salary\trash.blade.php ENDPATH**/ ?>