<?php $__env->startSection('title', 'Kuis'); ?>
<?php $__env->startSection('content'); ?>
<section class="page-hero"><span class="eyebrow">KUIS RUANGBUMI</span><h1>Seberapa kenal kamu<br><em>dengan bumi?</em></h1><p>Jawab lima pertanyaan singkat berikut. Ini kuis edukasi ringan untuk mengulang hal-hal yang sudah kamu pelajari.</p></section>
<section class="quiz-wrap"><div class="quiz-card" id="quizApp">
 <div class="quiz-top"><span class="quiz-kicker">UJI PENGETAHUAN</span><span id="progressText">Pertanyaan 1 dari 5</span></div><div class="progress-track"><div class="progress-fill" id="progressFill"></div></div>
 <div id="questionArea"><h2 id="questionText"></h2><div class="answers" id="answers"></div><p class="feedback" id="feedback" aria-live="polite"></p><button class="btn-primary quiz-next" id="nextBtn" disabled>Berikutnya <span>→</span></button></div>
 <div class="result-area" id="resultArea" hidden><div class="result-icon">🌎</div><span class="eyebrow">KUIS SELESAI</span><h2 id="resultTitle">Kerja bagus!</h2><p id="resultText"></p><button class="btn-primary" onclick="restartQuiz()">Ulangi kuis <span>↻</span></button></div>
</div></section>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
const questions = [
 {q:'Manakah contoh sampah organik?',a:['Botol plastik','Kulit pisang','Kaleng minuman'],correct:1,why:'Kulit pisang berasal dari makhluk hidup dan dapat terurai secara alami.'},
 {q:'Apa yang sebaiknya dilakukan pada botol plastik kosong sebelum disalurkan untuk didaur ulang?',a:['Dikosongkan dan dibersihkan','Dicampur dengan sisa makanan','Dibuang ke sungai'],correct:0,why:'Kosongkan dan bersihkan sesuai petunjuk fasilitas penerima.'},
 {q:'Kebiasaan apa yang membantu mengurangi kantong plastik sekali pakai?',a:['Meminta kantong tambahan','Membawa tas belanja pakai ulang','Menggunakan dua kantong sekaligus'],correct:1,why:'Tas pakai ulang dapat digunakan berkali-kali.'},
 {q:'Mengapa kita perlu merencanakan belanja makanan?',a:['Agar membeli sebanyak mungkin','Agar makanan cepat habis','Untuk membantu mengurangi makanan terbuang'],correct:2,why:'Daftar belanja membantu kita membeli sesuai kebutuhan.'},
 {q:'Apa langkah awal yang baik untuk menjaga lingkungan?',a:['Menunggu orang lain mulai','Memulai kebiasaan kecil secara konsisten','Mengabaikan sampah kecil'],correct:1,why:'Perubahan bisa dimulai dari tindakan sederhana yang dilakukan konsisten.'}
];
let current=0, score=0, selected=false;
function renderQuestion(){selected=false;document.getElementById('questionText').textContent=questions[current].q;document.getElementById('progressText').textContent=`Pertanyaan ${current+1} dari ${questions.length}`;document.getElementById('progressFill').style.width=`${(current/questions.length)*100}%`;document.getElementById('feedback').textContent='';document.getElementById('nextBtn').disabled=true;document.getElementById('nextBtn').innerHTML=current===questions.length-1?'Lihat hasil →':'Berikutnya →';const area=document.getElementById('answers');area.innerHTML='';questions[current].a.forEach((answer,index)=>{const btn=document.createElement('button');btn.type='button';btn.className='answer-option';btn.textContent=answer;btn.addEventListener('click',()=>chooseAnswer(index,btn));area.appendChild(btn);});}
function chooseAnswer(index,button){if(selected)return;selected=true;const q=questions[current];document.querySelectorAll('.answer-option').forEach((el,i)=>{el.disabled=true;if(i===q.correct)el.classList.add('correct');});if(index===q.correct){score++;document.getElementById('feedback').textContent='Benar! '+q.why;}else{button.classList.add('incorrect');document.getElementById('feedback').textContent='Belum tepat. '+q.why;}document.getElementById('nextBtn').disabled=false;}
document.getElementById('nextBtn').addEventListener('click',()=>{if(!selected)return;current++;if(current<questions.length){renderQuestion();}else{document.getElementById('questionArea').hidden=true;document.getElementById('progressFill').style.width='100%';document.getElementById('resultArea').hidden=false;document.getElementById('resultTitle').textContent=score>=4?'Hebat, pengetahuanmu keren!':score>=2?'Terus belajar, ya!':'Awal yang baik!';document.getElementById('resultText').textContent=`Kamu menjawab ${score} dari ${questions.length} pertanyaan dengan benar. Baca kembali panduan RuangBumi dan coba lagi kapan saja.`;}});
function restartQuiz(){current=0;score=0;document.getElementById('questionArea').hidden=false;document.getElementById('resultArea').hidden=true;renderQuestion();}
renderQuestion();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RuangBumi_Laravel12\resources\views/pages/quiz.blade.php ENDPATH**/ ?>