<?php $__env->startSection('content'); ?>
<!-- ===== Hero slider (soft crossfade). Local photo first, online fallback second. ===== -->
<section class="hero" aria-label="IC2S 2027 in Rabat">
  <div class="hero-slides" data-slider data-interval="7000">
    <div class="hero-slide" data-caption="Hassan Tower, Rabat" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-01.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Hassan_Tower.jpg?width=1920')"></div>
    <div class="hero-slide" data-caption="Kasbah of the Udayas, Rabat" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-02.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Kasbah_des_Oudaias_P1060356.JPG?width=1920')"></div>
    <div class="hero-slide" data-caption="Mausoleum of Mohammed V, Rabat" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-03.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Mausoleum_of_Mohammed_V_Rabat_Morocco.jpg?width=1920')"></div>
    <div class="hero-slide" data-caption="The Bou Regreg river, Rabat" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-04.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/BouRegreg.jpg?width=1920')"></div>
    <div class="hero-slide" data-caption="Bab Oudaya gate, Rabat" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-05.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Bab_Oudaia2.jpg?width=1920')"></div>
  </div>
  <div class="container hero-content">
    <span class="hero-eyebrow">1st International Conference · Morocco &amp; Senegal</span>
    <h1>IC2S <span class="accent">2027</span></h1>
    <p class="hero-sub">International Conference on Cybersecurity, Artificial Intelligence and Web Technologies — a forum for researchers and doctoral students to present and discuss their work.</p>
    <div class="hero-meta">
      <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>3 – 4 May 2027</span>
      <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s7-6.2 7-12a7 7 0 10-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>SUPMTI Rabat, Morocco</span>
    </div>
    <div class="hero-actions">
      <a class="btn btn-gold" href="<?php echo e(route('call-for-papers')); ?>">Call for Papers</a>
      <a class="btn btn-outline" href="<?php echo e(route('important-dates')); ?>">Important Dates</a>
    </div>
  </div>
  <div class="hero-dots" aria-label="Slides"></div>
  <div class="hero-caption" aria-live="polite"></div>
</section>

<!-- ===== Countdown ===== -->
<div class="container countdown-wrap">
  <div class="countdown" data-countdown="2027-05-03T09:00:00+01:00">
    <div class="countdown-label"><strong>Conference opens in</strong><small>Monday 3 May 2027 · Rabat</small></div>
    <div class="countdown-item"><b data-cd="days">0</b><span>Days</span></div>
    <div class="countdown-item"><b data-cd="hours">00</b><span>Hours</span></div>
    <div class="countdown-item"><b data-cd="minutes">00</b><span>Minutes</span></div>
    <div class="countdown-item"><b data-cd="seconds">00</b><span>Seconds</span></div>
  </div>
</div>

<!-- ===== About ===== -->
<section class="section" id="about">
  <div class="container split">
    <div class="reveal">
      <span class="kicker">About the conference</span>
      <h2>Where Moroccan and Senegalese research meet</h2>
      <p class="lead">IC2S gives researchers and doctoral students a forum to present their work, discuss research methods and findings with peers, and receive feedback on ongoing research.</p>
      <ul class="check-list">
        <li><strong>Scientific exchange</strong> — discuss methods and results with peers and get feedback on ongoing work.</li>
        <li><strong>Academic audience</strong> — researchers, faculty members and doctoral students working in computing.</li>
        <li><strong>Morocco and Senegal</strong> — bringing the two academic communities together and opening opportunities for joint research.</li>
      </ul>
      <a class="btn btn-outline-dark" href="<?php echo e(route('about')); ?>">Learn more</a>
    </div>
    <div class="about-visual reveal" style="background-image:url('<?php echo e(asset('assets/img/slider/rabat-02.jpg')); ?>'), url('https://commons.wikimedia.org/wiki/Special:FilePath/Kasbah_des_Oudaias_P1060356.JPG?width=1200')">
      <div class="badge"><b>2 days</b><small>of talks &amp; exchanges in Rabat</small></div>
    </div>
  </div>
</section>

<!-- ===== Research tracks ===== -->
<section class="section section-soft" id="tracks">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Research tracks</span>
      <h2>Three tracks, one community</h2>
      <p class="lead">Original contributions are welcome in the following research tracks.</p>
    </div>
    <div class="grid grid-3">
      <article class="card track-card reveal">
        <div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/><path d="M9 12l2 2 4-4"/></svg></div>
        <h3>Cybersecurity</h3>
        <p>Security of systems, networks, data and applications.</p>
        <div class="example">Example: evaluating methods for detecting anomalies in enterprise networks.</div>
      </article>
      <article class="card track-card gold reveal">
        <div class="card-icon icon-gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg></div>
        <h3>Artificial Intelligence &amp; Machine Learning</h3>
        <p>Models, methods and applications of AI and machine learning.</p>
        <div class="example">Example: comparing model performance on classroom or research datasets.</div>
      </article>
      <article class="card track-card red reveal">
        <div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20"/></svg></div>
        <h3>Web Technologies &amp; Applications</h3>
        <p>Design, engineering and evaluation of web systems and applications.</p>
        <div class="example">Example: measuring accessibility and performance in web applications.</div>
      </article>
    </div>
    <p style="text-align:center;margin-top:2.5rem"><a class="btn btn-outline-dark" href="<?php echo e(route('tracks')); ?>">See all track details</a></p>
  </div>
</section>

<!-- ===== Important dates ===== -->
<section class="section section-dark" id="dates">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Important dates</span>
      <h2>Mark your calendar</h2>
      <p class="lead">Submission deadlines will be announced with the Call for Papers.</p>
    </div>
    <div class="timeline reveal">
      <div class="timeline-item"><div class="timeline-dot">1</div><h4>Paper submission</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">2</div><h4>Notification to authors</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">3</div><h4>Final paper</h4><div class="date"><span class="tba">To be announced</span></div></div>
      <div class="timeline-item"><div class="timeline-dot">★</div><h4>Conference</h4><div class="date">3 – 4 May 2027</div></div>
    </div>
  </div>
</section>

<!-- ===== Format ===== -->
<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Conference format</span>
      <h2>An in-person conference in Rabat</h2>
    </div>
    <div class="grid grid-3">
      <div class="feature reveal"><div class="card-icon icon-navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.9M16 3.1a4 4 0 010 7.8"/></svg></div><div><h3>On-site presentations</h3><p>Presentations are planned in person at SUPMTI Rabat.</p></div></div>
      <div class="feature reveal"><div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div><div><h3>Remote participation</h3><p>The committee may allow a remote presentation in documented exceptional circumstances.</p></div></div>
      <div class="feature reveal"><div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg></div><div><h3>Sessions by track</h3><p>Papers are grouped by research track, with time for questions after each talk.</p></div></div>
    </div>
  </div>
</section>

<!-- ===== Organizers ===== -->
<section class="section section-sand" id="organizers">
  <div class="container">
    <div class="section-head center reveal">
      <span class="kicker">Organizers</span>
      <h2>Co-organized by</h2>
    </div>
    <div class="partners reveal">
      <div class="partner"><img src="<?php echo e(asset('assets/img/logos/supmti-rabat.svg')); ?>" alt="SUPMTI Rabat logo"><div><strong>SUPMTI Rabat</strong><small>GENIUS Laboratory · Morocco</small></div></div>
      <div class="partner"><img src="<?php echo e(asset('assets/img/logos/ept-senegal.svg')); ?>" alt="EPT logo"><div><strong>École Polytechnique de Thiès</strong><small>Senegal</small></div></div>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div>
        <h2>Share your research at IC2S 2027</h2>
        <p>The Call for Papers and the submission platform will open soon.</p>
      </div>
      <a class="btn btn-gold" href="<?php echo e(route('call-for-papers')); ?>">Read the Call for Papers</a>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/home.blade.php ENDPATH**/ ?>