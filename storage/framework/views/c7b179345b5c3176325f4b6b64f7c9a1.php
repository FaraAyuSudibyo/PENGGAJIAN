<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Transaksi Gaji</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .wrapper {
            width: 100%;
            padding: 20px;
        }

        .salary-card {
            width: 360px;
            padding: 18px 22px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .header-title {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .separator {
            margin: 10px 0;
            height: 1px;
            border: none;
            background: rgba(0,0,0,0.2);
        }

        .title {
            margin: 0 0 10px 0;
            font-weight: bold;
        }

        .detail-row small {
            font-weight: bold;
            display: inline-block;
            width: 110px;
        }
    </style>
</head>

<body>
    <div class="wrapper">

        <div class="salary-card">
            <div class="header">
                <p class="header-title">Bukti Transaksi Gaji Karyawan</p>
                <small><?php echo e($salary->id); ?>/<?php echo e(date('Y')); ?></small>
            </div>

            <hr class="separator">

            <div class="body">
                <p class="title"><?php echo e($salary->user->name); ?></p>

                <div class="detail-row">
                    <small>Bulan :</small> <?php echo e($salary->bulan); ?><br>
                    <small>Tanggal Cair :</small>
                        <?php echo e(\Carbon\Carbon::parse($salary->created_at)->format('d F Y')); ?> <br>

                    <small>Gaji Pokok :</small>
                        Rp <?php echo e(number_format($salary->gaji_pokok,0,',','.')); ?> <br>

                    <small>Tunjangan BPJS :</small>
                        Rp <?php echo e(number_format($salary->tunjangan_bpjs,0,',','.')); ?> <br>

                    <small>Potongan :</small>
                        Rp <?php echo e(number_format($salary->potongan,0,',','.')); ?> <br>

                    <small>Total Diterima :</small>
                        <b>Rp <?php echo e(number_format($salary->total,0,',','.')); ?></b>
                </div>
            </div>

            <hr class="separator">

            <small><i>Dicetak otomatis oleh sistem payroll</i></small>
        </div>

    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\penggajian\resources\views/admin/salary/pdf.blade.php ENDPATH**/ ?>