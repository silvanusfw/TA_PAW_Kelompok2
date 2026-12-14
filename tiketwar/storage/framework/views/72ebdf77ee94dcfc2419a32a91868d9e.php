

<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

    <img src="<?php echo e(asset('images/banner.jpg')); ?>" class="img-fluid rounded mb-4" alt="Banner konser TiketWar">

    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <h1 class="display-5 fw-bold">Selamat Datang di TiketWar</h1>
        <p class="lead">Tempat war tiket konser paling gercep!</p>


        <div class="row mt-4">
            <!-- Jumlah Konser -->
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">
                            <?php echo e($jumlahKonser); ?>

                        </div>
                        <div class="text-muted">
                            Jumlah Konser
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jumlah Promotor -->
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">
                            <?php echo e($jumlahPromotor); ?>

                        </div>
                        <div class="text-muted">
                            Jumlah Promotor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Sisa Tiket -->
            <div class="col-md-4 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <div class="display-6">
                            <?php echo e(number_format($totalSisa, 0, ',', '.')); ?>

                        </div>
                        <div class="text-muted">
                            Total Sisa Tiket
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a href="<?php echo e(route('konser.index')); ?>" class="btn btn-primary btn-lg">Lihat Daftar Konser</a>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Documents\MY KULIAH\Sem 5\PAW\TUBES\project\TiketWar\TA_PAW_Kelompok2\tiketwar\resources\views/home.blade.php ENDPATH**/ ?>