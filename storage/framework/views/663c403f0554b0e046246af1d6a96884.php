<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard HRD</h1>
                    <p class="text-gray-600">Halo, <?php echo e(Auth::user()->name); ?>! Semangat bekerja hari ini!</p>
                </div>
                <div class="text-sm text-gray-500">
                    <?php echo e(now()->format('l, d F Y')); ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Karyawan Aktif -->
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Karyawan Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">148</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <i class="fa-solid fa-user-check text-blue-500 text-xl"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">8 karyawan cuti</span>
                </div>
            </div>

            <!-- Kehadiran Hari Ini -->
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Hadir Hari Ini</p>
                        <p class="text-2xl font-bold text-gray-900">142</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <i class="fa-solid fa-calendar-day text-green-500 text-xl"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">6 karyawan absen</span>
                </div>
            </div>

            <!-- Pengajuan Pending -->
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pengajuan</p>
                        <p class="text-2xl font-bold text-gray-900">12</p>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-lg">
                        <i class="fa-solid fa-clock text-orange-500 text-xl"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">Menunggu persetujuan</span>
                </div>
            </div>

            <!-- Gaji Bulan Ini -->
            <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Gaji Bulan Ini</p>
                        <p class="text-2xl font-bold text-gray-900">Rp 850 Jt</p>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg">
                        <i class="fa-solid fa-wallet text-purple-500 text-xl"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="text-xs text-gray-500">Perkiraan total</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Kehadiran Bulan Ini -->
            <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Statistik Kehadiran Bulan Ini</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                            <span class="text-sm font-medium">Hadir</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">2,840 orang</span>
                            <span class="text-sm font-medium text-green-600">85%</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                            <span class="text-sm font-medium">Terlambat</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">320 orang</span>
                            <span class="text-sm font-medium text-yellow-600">10%</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 10%"></div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                            <span class="text-sm font-medium">Tidak Hadir</span>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">160 orang</span>
                            <span class="text-sm font-medium text-red-600">5%</span>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 5%"></div>
                    </div>
                </div>
            </div>

            <!-- Pengajuan Terbaru -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Pengajuan Terbaru</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium">Cuti Tahunan</p>
                            <p class="text-xs text-gray-600">Siti Rahayu - 5 hari</p>
                        </div>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pending</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium">Izin Sakit</p>
                            <p class="text-xs text-gray-600">Ahmad Fauzi - 2 hari</p>
                        </div>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">Dokumen</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium">Lembur</p>
                            <p class="text-xs text-gray-600">Tim IT - Weekend</p>
                        </div>
                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Disetujui</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <div>
                            <p class="text-sm font-medium">Cuti Darurat</p>
                            <p class="text-xs text-gray-600">Dewi Sartika - 3 hari</p>
                        </div>
                        <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full">Ditolak</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Aksi Cepat HRD</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="<?php echo e(route('staff.users.index')); ?>" class="p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                    <div class="flex flex-col items-center text-center space-y-2">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <i class="fa-solid fa-user-plus text-blue-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-sm text-gray-900">Tambah Karyawan</span>
                    </div>
                </a>
                <a href="<?php echo e(route('staff.attendances.index')); ?>" class="p-4 border border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-colors">
                    <div class="flex flex-col items-center text-center space-y-2">
                        <div class="p-3 bg-green-100 rounded-lg">
                            <i class="fa-solid fa-clipboard-check text-green-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-sm text-gray-900">Rekap Absensi</span>
                    </div>
                </a>
                <a href="<?php echo e(route('staff.salarys.index')); ?>" class="p-4 border border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <div class="flex flex-col items-center text-center space-y-2">
                        <div class="p-3 bg-purple-100 rounded-lg">
                            <i class="fa-solid fa-calculator text-purple-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-sm text-gray-900">Hitung Gaji</span>
                    </div>
                </a>
                <a href="#" class="p-4 border border-gray-200 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-colors">
                    <div class="flex flex-col items-center text-center space-y-2">
                        <div class="p-3 bg-orange-100 rounded-lg">
                            <i class="fa-solid fa-file-export text-orange-600 text-xl"></i>
                        </div>
                        <span class="font-medium text-sm text-gray-900">Export Laporan</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\staff\dashboard.blade.php ENDPATH**/ ?>