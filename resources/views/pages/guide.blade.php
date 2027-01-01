@extends('layouts.app')
@section('title', 'Pilah Sampah')
@section('content')
<section class="page-hero"><span class="eyebrow">PANDUAN PRAKTIS</span><h1>Kenali sampah,<br><em>pilah dengan tepat.</em></h1><p>Memisahkan sampah membantu menentukan cara pengelolaan berikutnya. Mulailah dengan mengenali jenisnya.</p></section>
<section class="content-section"><div class="section-intro left"><span class="eyebrow">TIGA KATEGORI DASAR</span><h2>Ke mana sampah harus pergi?</h2><p>Contoh berikut merupakan panduan umum. Ikuti aturan pemilahan yang berlaku di lingkungan tempat tinggalmu.</p></div>
<div class="category-grid">
 <article class="category-card organic"><div class="category-symbol">🍂</div><span class="category-tag">01 · ORGANIK</span><h3>Sampah organik</h3><p>Berasal dari sisa makhluk hidup dan dapat terurai secara alami.</p><div class="example"><b>Contoh</b><span>Sisa sayur dan buah, daun kering, ampas kopi.</span></div><div class="tip"><b>Ide pengelolaan</b><span>Dapat diolah menjadi kompos dengan cara yang sesuai.</span></div></article>
 <article class="category-card recyclable"><div class="category-symbol">♻️</div><span class="category-tag">02 · ANORGANIK</span><h3>Sampah anorganik</h3><p>Material yang umumnya membutuhkan waktu lebih lama untuk terurai.</p><div class="example"><b>Contoh</b><span>Botol plastik, kaleng, kertas, dan kardus bersih.</span></div><div class="tip"><b>Ide pengelolaan</b><span>Pilah sesuai bahan, bersihkan bila perlu, lalu salurkan ke bank sampah atau fasilitas daur ulang.</span></div></article>
 <article class="category-card residue"><div class="category-symbol">🧹</div><span class="category-tag">03 · RESIDU</span><h3>Sampah residu</h3><p>Sampah yang sulit didaur ulang melalui fasilitas umum yang tersedia.</p><div class="example"><b>Contoh</b><span>Tisu bekas, popok sekali pakai, dan kemasan multilapis tertentu.</span></div><div class="tip"><b>Ide pengelolaan</b><span>Kurangi dari sumbernya dan buang sesuai layanan pengangkutan setempat.</span></div></article>
</div></section>
<section class="note-panel"><span class="note-icon">💡</span><div><h3>Jangan lupa cek kondisi barang</h3><p>Kemasan yang akan didaur ulang sebaiknya dikosongkan dan dibersihkan sesuai petunjuk fasilitas penerima. Tidak semua jenis plastik atau kertas diterima di setiap tempat.</p></div></section>
@endsection
