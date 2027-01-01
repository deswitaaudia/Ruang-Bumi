<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RuangBumi - belajar kebiasaan ramah lingkungan dan memilah sampah dari rumah.">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> | RuangBumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<header class="site-header"><nav class="nav-wrap">
    <a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-icon">✿</span> Ruang<span>Bumi</span></a>
    <button class="menu-toggle" aria-label="Buka menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    <div class="nav-links">
        <a class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Beranda</a>
        <a class="<?php echo e(request()->routeIs('guide') ? 'active' : ''); ?>" href="<?php echo e(route('guide')); ?>">Pilah Sampah</a>
        <a class="<?php echo e(request()->routeIs('habits') ? 'active' : ''); ?>" href="<?php echo e(route('habits')); ?>">Kebiasaan Hijau</a>
        <a class="nav-quiz" href="<?php echo e(route('quiz')); ?>">Coba Kuis <span>→</span></a>
    </div>
</nav></header>
<main><?php echo $__env->yieldContent('content'); ?></main>
<footer class="footer"><a class="brand" href="<?php echo e(route('home')); ?>"><span class="brand-icon">✿</span> Ruang<span>Bumi</span></a>
    <p>Langkah kecil hari ini, lingkungan lebih baik esok hari.</p><small>© <?php echo e(date('Y')); ?> RuangBumi · Website edukasi lingkungan</small>
</footer>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body></html>
<?php /**PATH C:\xampp\htdocs\RuangBumi_Laravel12\resources\views/layouts/app.blade.php ENDPATH**/ ?>