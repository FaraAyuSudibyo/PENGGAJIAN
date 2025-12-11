<?php $__env->startSection('content'); ?>

<style>
    .welcome-wrapper {
        animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .stats-card {
        border-radius: 12px;
        transition: 0.25s;
    }
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }
</style>

<div class="welcome-wrapper">

    
    <div class="p-5 mb-5 text-center text-white" style="background: linear-gradient(135deg, #070b50, #090c49); border-radius: 14px;">
        <h2 class="font-weight-bold mb-3">Solusi Penggajian Modern</h2>
        <p style="font-size: 17px;">
            Sistem penggajian berbasis digital yang dirancang untuk mempercepat proses administrasi
            dan meningkatkan efisiensi kerja.
        </p>
        
    </div>

    
    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card stats-card p-4">
                <h5 class="font-weight-bold mb-2">Cepat & Otomatis</h5>
                <p class="text-muted mb-0">
                    Hitung penggajian secara otomatis tanpa proses manual yang memakan waktu.
                </p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card stats-card p-4">
                <h5 class="font-weight-bold mb-2">Aman & Transparan</h5>
                <p class="text-muted mb-0">
                    Data tersimpan rapi dan aman sehingga mudah dilacak kapan pun dibutuhkan.
                </p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card stats-card p-4">
                <h5 class="font-weight-bold mb-2">Mudah Digunakan</h5>
                <p class="text-muted mb-0">
                    Tampilan intuitif memungkinkan karyawan dan admin menggunakannya tanpa kesulitan.
                </p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/user/dashboard.blade.php ENDPATH**/ ?>