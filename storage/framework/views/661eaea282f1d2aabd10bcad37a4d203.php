<footer class="site-footer">
  <div class="flag-ribbon" aria-hidden="true"></div>
  <div class="container">
    <div class="footer-grid" style="padding-top:3rem">
      <div class="footer-brand">
        <img src="<?php echo e(asset('assets/img/logo-ic2s-white.svg')); ?>" alt="IC2S">
        <p>IC2S 2027 brings together researchers and doctoral students from Morocco, Senegal and beyond to share research in cybersecurity, artificial intelligence and web technologies.</p>
      </div>
      <div>
        <h4>Conference</h4>
        <ul>
          <li><a href="<?php echo e(route('about')); ?>">About</a></li>
          <li><a href="<?php echo e(route('tracks')); ?>">Research Tracks</a></li>
          <li><a href="<?php echo e(route('committees')); ?>">Committees</a></li>
          <li><a href="<?php echo e(route('program')); ?>">Program</a></li>
          <li><a href="<?php echo e(route('past-events')); ?>">Past Events</a></li>
        </ul>
      </div>
      <div>
        <h4>Authors</h4>
        <ul>
          <li><a href="<?php echo e(route('call-for-papers')); ?>">Call for Papers</a></li>
          <li><a href="<?php echo e(route('call-for-papers')); ?>#guidelines">Author Guidelines</a></li>
          <li><a href="<?php echo e(route('important-dates')); ?>">Important Dates</a></li>
          <li><a href="<?php echo e(route('registration')); ?>">Registration</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li>SUPMTI Rabat, Rabat, Morocco</li>
          <li><a href="mailto:contact@ic2s-conf.org">contact@ic2s-conf.org</a> <span class="tba">placeholder</span></li>
          <li><a href="<?php echo e(route('venue')); ?>">Venue &amp; travel</a></li>
          <li><a href="<?php echo e(route('contact')); ?>">Contact form</a></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <span data-year>2027</span> IC2S · Organized by SUPMTI Rabat (Morocco) and EPT (Senegal)</span>
    <span><a href="<?php echo e(route('credits')); ?>">Image credits</a></span>
  </div>
</footer>
<a class="back-to-top" href="#main" aria-label="Back to top">↑</a>
<script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
<?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/partials/footer.blade.php ENDPATH**/ ?>