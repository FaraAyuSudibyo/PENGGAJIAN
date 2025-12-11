<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
    <?php endif; ?>
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(route('admin.attendances.export')); ?>" class="btn btn-primary me-2">Export (.XLSX)</a>
            <a href="<?php echo e(route('admin.attendances.trash')); ?>" class="btn btn-danger me-2">Data Sampah</a>
            <a href="<?php echo e(route('admin.attendances.create')); ?>" class="btn btn-success">Tambah Data</a>
        </div>
    <h5>Daftar Absensi Karyawan</h5>
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Keterangan</th>
                <th>Alasan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($attendance->user->name ?? '-'); ?></td>
                    <td><?php echo e($attendance->tanggal); ?></td>
                    <td><?php echo e($attendance->jam_masuk); ?></td>
                    <td><?php echo e($attendance->jam_keluar); ?></td>
                    <td>
                        <span class="badge
                            <?php if($attendance->keterangan == 'Hadir'): ?> bg-success
                            <?php elseif($attendance->keterangan == 'Sakit'): ?> bg-warning
                            <?php elseif($attendance->keterangan == 'Izin'): ?> bg-info
                            <?php else: ?> bg-primary
                            <?php endif; ?>">
                            <?php echo e($attendance->keterangan); ?>

                        </span>
                    </td>
                    <td><?php echo e($attendance->alasan); ?></td>
                    <td class="d-flex gap-2">
                        <a href="<?php echo e(route('admin.attendances.edit', $attendance->id)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="<?php echo e(route('admin.attendances.delete', $attendance->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data absensi</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\admin\attendance\index.blade.php ENDPATH**/ ?>