<?php $__env->startSection('title', 'Contact'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Contact', 'subtitle' => 'Reach the organizing committee.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container split" style="align-items:start">
    <div class="reveal">
      <span class="kicker">Get in touch</span>
      <h2>Contact the organizers</h2>
      <p class="lead">Questions about submissions, registration or travel? Write to us.</p>
      <ul class="check-list">
        <li>Email: <a href="mailto:contact@ic2s-conf.org">contact@ic2s-conf.org</a> <span class="tba">placeholder</span></li>
        <li>Venue: SUPMTI Rabat, Rabat, Morocco</li>
        <li>Partner: École Polytechnique de Thiès, Senegal</li>
      </ul>
    </div>
    <form class="card reveal" action="<?php echo e(route('contact.send')); ?>" method="post">
      <?php echo csrf_field(); ?>
      <?php if(session('status')): ?><p class="form-status"><?php echo e(session('status')); ?></p><?php endif; ?>
      <?php if($errors->any()): ?><ul class="form-errors"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
      <div class="form-grid">
        <div><label for="name">Full name</label><input id="name" name="name" value="<?php echo e(old('name')); ?>" required></div>
        <div><label for="email">Email</label><input id="email" name="email" value="<?php echo e(old('email')); ?>" type="email" required></div>
        <div class="full"><label for="subject">Subject</label>
          <select id="subject" name="subject"><option>Paper submission</option><option>Registration</option><option>Travel &amp; visa</option><option>Other</option></select></div>
        <div class="full"><label for="message">Message</label><textarea id="message" name="message" required><?php echo e(old('message')); ?></textarea></div>
        <div class="full"><button class="btn btn-primary" type="submit">Send message</button></div>
      </div>
    </form>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/contact.blade.php ENDPATH**/ ?>