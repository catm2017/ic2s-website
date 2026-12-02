<?php $__env->startSection('title', 'Research Tracks'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Research Tracks', 'subtitle' => 'Cybersecurity, Artificial Intelligence & Machine Learning, and Web Technologies & Applications.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container">
    <div class="notice reveal" style="margin-bottom:2.5rem">ℹ️ Track names and scope are pending approval by the organising committee. Topic lists below are indicative.</div>
    <div class="grid grid-3">
      <article class="card track-card reveal" id="cybersecurity">
        <div class="card-icon icon-green"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/><path d="M9 12l2 2 4-4"/></svg></div>
        <h3>Track 1 · Cybersecurity</h3>
        <ul>
          <li>Network and system security</li>
          <li>Intrusion and anomaly detection</li>
          <li>Cryptography and privacy</li>
          <li>Blockchain and decentralized trust</li>
          <li>Security of IoT and cloud environments</li>
          <li>Digital forensics and incident response</li>
        </ul>
        <div class="example">Example contribution: evaluating methods for detecting anomalies in enterprise networks.</div>
      </article>
      <article class="card track-card gold reveal" id="ai-ml">
        <div class="card-icon icon-gold"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/></svg></div>
        <h3>Track 2 · Artificial Intelligence &amp; Machine Learning</h3>
        <ul>
          <li>Machine learning and deep learning</li>
          <li>Natural language processing</li>
          <li>Computer vision</li>
          <li>AI for education, health and agriculture</li>
          <li>Responsible and explainable AI</li>
          <li>Datasets, benchmarks and evaluation</li>
        </ul>
        <div class="example">Example contribution: comparing model performance on classroom or research datasets.</div>
      </article>
      <article class="card track-card red reveal" id="web">
        <div class="card-icon icon-red"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 010 20M12 2a15 15 0 000 20"/></svg></div>
        <h3>Track 3 · Web Technologies &amp; Applications</h3>
        <ul>
          <li>Web engineering and architectures</li>
          <li>Accessibility and usability</li>
          <li>Web performance and optimization</li>
          <li>Web services, APIs and the semantic web</li>
          <li>Mobile and progressive web apps</li>
          <li>Web security and privacy</li>
        </ul>
        <div class="example">Example contribution: measuring accessibility and performance in web applications.</div>
      </article>
    </div>
  </div>
</section>
<section class="section section-soft">
  <div class="container"><div class="cta-band reveal"><div><h2>Ready to contribute?</h2><p>Read the Call for Papers for formats and submission details.</p></div><a class="btn btn-gold" href="<?php echo e(route('call-for-papers')); ?>">Call for Papers</a></div></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/tracks.blade.php ENDPATH**/ ?>