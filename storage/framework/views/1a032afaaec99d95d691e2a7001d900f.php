<?php $__env->startSection('title', 'About IC2S'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'About IC2S', 'subtitle' => 'Purpose, audience and organizers of the conference.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="kicker">Purpose</span>
      <h2>A forum for researchers and doctoral students</h2>
      <p class="lead">IC2S 2027 is the first edition of an international conference co-organized by SUPMTI Rabat (Morocco), through its GENIUS laboratory, and École Polytechnique de Thiès (Senegal).</p>
      <p>The conference gives researchers and doctoral students a place to present their work, discuss research methods and findings with peers, and receive feedback on ongoing research in cybersecurity, artificial intelligence and web technologies.</p>
    </div>
    <div class="about-visual reveal" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-01.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Hassan_Tower.jpg?width=1200')">
      <div class="badge"><b>1st</b><small>edition · Rabat 2027</small></div>
    </div>
  </div>
</section>
<section class="section section-soft">
  <div class="container">
    <div class="section-head center reveal"><span class="kicker">Objectives</span><h2>What IC2S brings together</h2></div>
    <div class="grid grid-3">
      <div class="card reveal"><div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></div><h3>Scientific exchange</h3><p>Discuss research methods and findings with peers and receive feedback on ongoing work.</p></div>
      <div class="card reveal"><div class="card-icon icon-gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10L12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg></div><h3>Academic audience</h3><p>Researchers, faculty members and doctoral students working in computing.</p></div>
      <div class="card reveal"><div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8l4 4-4 4"/></svg></div><h3>Morocco and Senegal</h3><p>Bring the two academic communities together and identify opportunities for joint research.</p></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-head center reveal"><span class="kicker">Organizers</span><h2>Co-organized by</h2></div>
    <div class="partners reveal">
      <div class="partner"><img src="<?php echo e(asset('assets/img/logos/supmti-rabat.svg')); ?>" alt="SUPMTI Rabat logo"><div><strong>SUPMTI Rabat</strong><small>GENIUS Laboratory · Morocco</small></div></div>
      <div class="partner"><img src="<?php echo e(asset('assets/img/logos/ept-senegal.svg')); ?>" alt="EPT logo"><div><strong>École Polytechnique de Thiès</strong><small>Senegal</small></div></div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/about.blade.php ENDPATH**/ ?>