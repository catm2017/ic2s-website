<?php $__env->startSection('title', 'Past Events'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Past Events', 'subtitle' => 'Previous editions of IC2S and related events of the organizers.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Archive</span>
      <h2>IC2S editions</h2>
      <p class="lead">IC2S 2027 in Rabat is the first edition of the conference. After each edition, its program, proceedings and photos will be archived on this page.</p>
    </div>
    <div class="grid grid-3">
      <div class="card reveal">
        <div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div>
        <h3>IC2S 2027 · Rabat</h3>
        <p>3 – 4 May 2027, SUPMTI Rabat, Morocco. First edition, co-organized with École Polytechnique de Thiès, Senegal.</p>
        <p><a href="<?php echo e(route('program')); ?>">See the program →</a></p>
      </div>
      <div class="card reveal">
        <div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
        <h3>Related events <span class="tba">TBA</span></h3>
        <p>Earlier workshops, seminars or doctoral days organized by SUPMTI Rabat (GENIUS laboratory) and EPT can be listed here.</p>
      </div>
      <div class="card reveal">
        <div class="card-icon icon-gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20V3H6.5A2.5 2.5 0 004 5.5v14z"/></svg></div>
        <h3>Proceedings</h3>
        <p>Links to the proceedings of each edition will be added once they are published.</p>
      </div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/past-events.blade.php ENDPATH**/ ?>