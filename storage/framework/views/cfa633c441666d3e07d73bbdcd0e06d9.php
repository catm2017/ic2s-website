<?php $__env->startSection('title', 'Registration'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Registration', 'subtitle' => 'Fees, inclusions and payment.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container">
    <div class="notice reveal" style="margin-bottom:2.5rem">⏳ Registration details and fees will be published later. Amounts below are placeholders.</div>
    <div class="section-head reveal"><span class="kicker">Fees</span><h2>Registration fees</h2></div>
    <div class="table-wrap reveal" style="margin-bottom:3rem">
      <table>
        <thead><tr><th>Category</th><th>Early registration</th><th>Late registration</th></tr></thead>
        <tbody>
          <tr><td>Doctoral student (author)</td><td>TBA</td><td>TBA</td></tr>
          <tr><td>Academic / researcher (author) — Morocco &amp; Senegal</td><td>TBA</td><td>TBA</td></tr>
          <tr><td>Academic / researcher (author) — international</td><td>TBA</td><td>TBA</td></tr>
          <tr><td>Industry participant</td><td>TBA</td><td>TBA</td></tr>
          <tr><td>Attendee (no paper)</td><td>TBA</td><td>TBA</td></tr>
        </tbody>
      </table>
    </div>
    <div class="grid grid-2">
      <div class="card reveal"><h3>What registration includes</h3><ul class="check-list"><li>Access to all sessions and keynotes</li><li>Conference kit and certificate of attendance</li><li>Coffee breaks and lunches</li></ul></div>
      <div class="card reveal"><h3>Payment</h3><p>Payment methods (bank transfer, on-site payment) will be detailed here.</p><a class="btn btn-primary" href="#" aria-disabled="true">Registration opens soon</a></div>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/registration.blade.php ENDPATH**/ ?>