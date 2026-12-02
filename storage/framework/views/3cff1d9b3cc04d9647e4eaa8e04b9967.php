<?php $__env->startSection('title', 'Call for Papers'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Call for Papers', 'subtitle' => 'Scope, author guidelines and submission.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container split" style="align-items:start">
    <div class="reveal">
      <span class="kicker">Call for Papers</span>
      <h2>Submit your original research</h2>
      <p class="lead">IC2S 2027 invites original research papers in its three research tracks: Cybersecurity, Artificial Intelligence &amp; Machine Learning, and Web Technologies &amp; Applications.</p>
      <p>Submissions should present unpublished work that is not under review elsewhere. Doctoral students are encouraged to submit ongoing work to receive feedback from the community.</p>
      <div class="notice">⏳ The final Call for Papers, accepted formats and submission platform will be published after approval by the organising committee.</div>
    </div>
    <div class="card reveal" id="submit">
      <h3>Submission</h3>
      <ul class="check-list">
        <li>Submission platform: <strong>OpenReview</strong> <span class="tba">to be confirmed</span></li>
        <li>Paper format and length: <span class="tba">to be announced</span></li>
        <li>Review process: peer review by the scientific committee</li>
        <li>Presentation: in person in Rabat</li>
      </ul>
      <a class="btn btn-primary" href="#" aria-disabled="true">Submission opens soon</a>
      <p style="margin-top:1rem"><a href="#" aria-disabled="true">Download the Call for Papers (PDF)</a> <span class="tba">soon</span></p>
    </div>
  </div>
</section>
<section class="section section-soft" id="guidelines">
  <div class="container">
    <div class="section-head reveal"><span class="kicker">Author guidelines</span><h2>Preparing your paper</h2></div>
    <div class="accordion reveal">
      <details open><summary>Scope</summary><div class="acc-body">Papers must fit one of the three research tracks. Choose the most relevant track when you submit.</div></details>
      <details><summary>Paper formats and template</summary><div class="acc-body">Accepted formats (full paper, short paper, etc.), page limits and the official template will be announced here.</div></details>
      <details><summary>Review process</summary><div class="acc-body">Each paper is reviewed by members of the scientific committee. The review model (single- or double-blind) will be confirmed with the Call for Papers.</div></details>
      <details><summary>Presentation</summary><div class="acc-body">Presentations take place in person, grouped by track, with time for questions. The committee may allow a remote presentation in documented exceptional circumstances.</div></details>
      <details><summary>Publication</summary><div class="acc-body">Publication venue and proceedings details will be announced.</div></details>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/call-for-papers.blade.php ENDPATH**/ ?>