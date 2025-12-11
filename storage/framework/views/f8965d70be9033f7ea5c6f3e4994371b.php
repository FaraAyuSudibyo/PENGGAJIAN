<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <h3 class="fw-bold mb-4">Dashboard Admin</h3>

    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow p-3 bg-primary text-white">
                <h5>Total Karyawan</h5>
                <h2><?php echo e($totalKaryawan); ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 bg-success text-white">
                <h5>Total Gaji Keluar</h5>
                <h2>Rp <?php echo e(number_format($totalGaji,0,',','.')); ?></h2>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-8">
            <div class="card shadow mb-4">
                <div class="card-header fw-bold">Grafik Total Gaji Per Bulan</div>
                <div class="card-body">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartBar').getContext('2d');

fetch("<?php echo e(route('admin.salarys.chart')); ?>")
    .then(response => response.json())
    .then(result => {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: result.labels,          // -> ["2025-12"]
                datasets: [{
                    label: 'Total Gaji',
                    data: result.data,          // -> [6800000]
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    })
    .catch(error => {
        console.error(error);
        alert('Gagal memuat grafik!');
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>