<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero">
 <div class="hero-content"><span class="eyebrow"><span class="dot"></span> MULAI DARI RUMAH, JAGA BUMI BERSAMA</span>
  <h1>Bumi yang sehat,<br><em>berawal dari kita.</em></h1>
  <p>Belajar merawat lingkungan tidak harus rumit. Kenali cara memilah sampah, kurangi barang sekali pakai, dan mulai kebiasaan baik dari hal sederhana.</p>
  <div class="hero-actions"><a class="btn-primary" href="<?php echo e(route('guide')); ?>">Jelajahi panduan <span>→</span></a><a class="text-link" href="<?php echo e(route('habits')); ?>">Temukan kebiasaan hijau</a></div>
  <div class="hero-note"><span>♡</span> Setiap langkah kecil punya arti.</div>
 </div>
 <div class="hero-visual"><div class="visual-orbit"></div><div class="visual-circle"></div>
  <div class="visual-card card-top"><span class="mini-icon">♻</span><div><b>Pilah</b><small>mulai dari rumah</small></div></div>
  <div class="visual-card card-bottom"><span class="mini-icon green">✦</span><div><b>Kurangi</b><small>sampah sekali pakai</small></div></div>
  <div class="earth-art"><div class="earth"><span class="land land-one"></span><span class="land land-two"></span><span class="shine"></span></div><div class="leaf leaf-one">❧</div><div class="leaf leaf-two">❧</div><div class="spark s-one">✦</div><div class="spark s-two">✧</div></div>
 </div>
</section>
<section class="quick-section"><div class="section-intro"><span class="eyebrow">JELAJAHI RUANGBUMI</span><h2>Mulai dari hal yang sederhana</h2><p>Pilih topik yang ingin kamu pelajari hari ini.</p></div>
 <div class="topic-grid">
  <a class="topic-card mint" href="<?php echo e(route('guide')); ?>"><span class="topic-icon">♻</span><h3>Kenali jenis sampah</h3><p>Pelajari perbedaan sampah organik, anorganik, dan residu.</p><span class="card-arrow">Baca panduan →</span></a>
  <a class="topic-card peach" href="<?php echo e(route('habits')); ?>"><span class="topic-icon">🌱</span><h3>Kebiasaan ramah bumi</h3><p>Temukan ide sederhana untuk mengurangi sampah setiap hari.</p><span class="card-arrow">Lihat kebiasaan →</span></a>
  <a class="topic-card lilac" href="<?php echo e(route('quiz')); ?>"><span class="topic-icon">✎</span><h3>Uji pengetahuanmu</h3><p>Jawab pertanyaan singkat dan lihat hasil belajarmu.</p><span class="card-arrow">Mulai kuis →</span></a>
 </div>
</section>
<section class="reminder"><div class="reminder-symbol">✦</div><div><span class="eyebrow">INGAT SELALU</span><h2>Tak perlu langsung sempurna.</h2><p>Pilih satu kebiasaan baik, lakukan secara konsisten, lalu ajak orang di sekitarmu. Perubahan besar bisa tumbuh dari tindakan kecil.</p></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RuangBumi_Laravel12\resources\views/pages/home.blade.php ENDPATH**/ ?>