@extends('layouts.app')
@section('title', 'Kebiasaan Hijau')
@section('content')
<section class="page-hero"><span class="eyebrow">LANGKAH KECIL SETIAP HARI</span><h1>Hidup lebih bijak,<br><em>bumi lebih terjaga.</em></h1><p>Kamu tidak harus mengubah semuanya sekaligus. Coba beberapa kebiasaan sederhana berikut dan pilih yang paling mudah dilakukan.</p></section>
<section class="content-section"><div class="habit-list">
 <article class="habit-row"><div class="habit-number">01</div><div class="habit-icon">🛍️</div><div class="habit-copy"><h3>Bawa tas belanja sendiri</h3><p>Simpan tas pakai ulang di tas harian agar mudah dibawa saat berbelanja.</p></div><span class="habit-label">Bisa dimulai hari ini</span></article>
 <article class="habit-row"><div class="habit-number">02</div><div class="habit-icon">💧</div><div class="habit-copy"><h3>Gunakan botol minum isi ulang</h3><p>Bawa botol minum sendiri dan isi kembali ketika tersedia fasilitas air minum yang aman.</p></div><span class="habit-label">Kurangi kemasan</span></article>
 <article class="habit-row"><div class="habit-number">03</div><div class="habit-icon">🥬</div><div class="habit-copy"><h3>Rencanakan kebutuhan makanan</h3><p>Buat daftar belanja dan ambil porsi secukupnya untuk membantu mengurangi makanan terbuang.</p></div><span class="habit-label">Hindari mubazir</span></article>
 <article class="habit-row"><div class="habit-number">04</div><div class="habit-icon">🔌</div><div class="habit-copy"><h3>Hemat energi di rumah</h3><p>Matikan lampu dan perangkat elektronik saat tidak digunakan, selama aman dilakukan.</p></div><span class="habit-label">Hemat energi</span></article>
 <article class="habit-row"><div class="habit-number">05</div><div class="habit-icon">🌿</div><div class="habit-copy"><h3>Rawat tanaman di sekitar</h3><p>Mulai dari satu tanaman, siram secukupnya, dan kenali kebutuhan perawatannya.</p></div><span class="habit-label">Dekat dengan alam</span></article>
</div></section>
<section class="reminder"><div class="reminder-symbol">♡</div><div><span class="eyebrow">TANTANGAN MINGGU INI</span><h2>Pilih satu kebiasaan untuk dicoba.</h2><p>Tandai kebiasaan yang sudah kamu lakukan. Daftar ini hanya tersimpan selama halaman terbuka.</p><div class="habit-checks"><label><input type="checkbox"> Membawa tas pakai ulang</label><label><input type="checkbox"> Membawa botol minum</label><label><input type="checkbox"> Memilah sampah di rumah</label></div></div></section>
@endsection
