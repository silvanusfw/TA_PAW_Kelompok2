<nav class="navbar navbar-expand navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">TiketWar</a>
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a></li>
            <li class="nav-item"><a class="nav-link"href="<?php echo e(route('konser.index')); ?>">Konser</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('promotor.index')); ?>">Promotor</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('tentang')); ?>">Tentang</a></li>
            
            <?php if(auth()->guard()->check()): ?> 
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('pesanan.index')); ?>">Pesanan</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('laporan.index')); ?>">Laporan</a></li> 
            <?php endif; ?>
        </ul>

        <ul class="navbar-nav ms-auto"> 
            <?php if(auth()->guard()->check()): ?>  
                <li class="nav-item d-flex align-items-center me-2">  
                    <span class="navbar-text"><?php echo e(auth()->user()->name); ?></span>  
                </li>  

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('akun.password')); ?>">
                        Ganti Kata Sandi
                    </a>
                </li>

                <li class="nav-item">  
                    <form action="<?php echo e(route('logout')); ?>" method="POST">  
                    <?php echo csrf_field(); ?>  
                        <button type="submit"  
                            class="btn btn-sm btn-outline-secondary">Keluar</button> 
                    </form>  
                </li>  
            <?php endif; ?>  
            
            <?php if(auth()->guard()->guest()): ?>  
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Login Admin</a></li>  
            <?php endif; ?>  
        </ul> 
    </div>
</nav><?php /**PATH C:\Users\LENOVO\Documents\MY KULIAH\Sem 5\PAW\TUBES\project\TiketWar\TA_PAW_Kelompok2\tiketwar\resources\views/partials/navbar.blade.php ENDPATH**/ ?>