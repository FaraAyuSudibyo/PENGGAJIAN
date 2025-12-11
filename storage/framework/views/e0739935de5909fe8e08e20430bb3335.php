<?php $__env->startSection('content'); ?>
    <div class="container mt-5">
        <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
        <?php endif; ?>
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(route('admin.users.export')); ?>" class="btn btn-secondary me-2">Export (.XLSX)</a>
            <a href="<?php echo e(route('admin.users.trash')); ?>" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Karyawan</h5>
        <table class="table table-boarder">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
            
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    
                    <th><?php echo e($index+1); ?></th>
                    
                    <th><?php echo e($item['name']); ?></th>
                    <th><?php echo e($item['email']); ?></th>
                    <td>
                        <?php if($item->role == 'staff'): ?>
                            <span class="badge badge-primary">Staff</span>
                        <?php elseif($item->role == 'admin'): ?>
                            <span class="badge badge-success">Admin</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Pegawai</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($item->keterangan == 'Hadir'): ?>
                            <span class="badge badge-success">Hadir</span>
                        <?php elseif($item->keterangan == 'izin'): ?>
                            <span class="badge badge-success">Izin</span>
                        <?php elseif($item->keterangan == 'sakit'): ?>
                            <span class="badge badge-success">Sakit</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Cuti</span>
                        <?php endif; ?>
                    </td>
                    <th class="d-flex">
                         
                        
                        <a href="<?php echo e(route('admin.users.edit',['id' => $item['id']])); ?>" class="btn btn-secondary">Edit</a>
                        <form action="<?php echo e(route('admin.users.delete', ['id'=> $item ['id']])); ?>" method="post">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                              <Button type="submit"  class="btn btn-danger">Hapus</Button>
                        </form>
                    </th>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\staff\user\index.blade.php ENDPATH**/ ?>