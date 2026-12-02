<?php $__env->startSection('title', 'Venue & Travel'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.page-hero', ['title' => 'Venue & Travel', 'subtitle' => 'SUPMTI Rabat, Morocco — getting there and staying in Rabat.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section class="section">
  <div class="container split">
    <div class="reveal">
      <span class="kicker">Venue</span>
      <h2>SUPMTI Rabat</h2>
      <p class="lead">The conference takes place at SUPMTI Rabat, in Morocco's capital city.</p>
      <ul class="check-list">
        <li>Address: SUPMTI Rabat, Rabat, Morocco <span class="tba">full address to add</span></li>
        <li>Dates: Monday 3 – Tuesday 4 May 2027</li>
        <li>Nearest airport: Rabat–Salé Airport (RBA); Casablanca Mohammed V (CMN) is about 1h30 away by train or road</li>
      </ul>
    </div>
    <iframe class="map-frame reveal" title="Map of Rabat" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=-6.90%2C33.97%2C-6.78%2C34.05&amp;layer=mapnik"></iframe>
  </div>
</section>
<section class="section section-sand">
  <div class="container">
    <div class="section-head center reveal"><span class="kicker">Discover Rabat</span><h2>A UNESCO World Heritage capital</h2><p class="lead">Rabat combines a historic medina, Andalusian gardens and a modern riverside along the Bou Regreg.</p></div>
    <div class="grid grid-3">
      <div class="card reveal"><h3>Hassan Tower</h3><p>The unfinished 12th-century minaret facing the Mausoleum of Mohammed V.</p></div>
      <div class="card reveal"><h3>Kasbah of the Udayas</h3><p>Blue-and-white alleys and Andalusian gardens above the Atlantic.</p></div>
      <div class="card reveal"><h3>Bou Regreg riverside</h3><p>The marina, the Grand Theatre and the view across to Salé.</p></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-head reveal"><span class="kicker">Practical information</span><h2>Travel &amp; accommodation</h2></div>
    <div class="accordion reveal">
      <details open><summary>Visa</summary><div class="acc-body">Senegalese citizens do not need a visa for short stays in Morocco. Other participants should check requirements with their nearest Moroccan consulate. Invitation letters can be provided on request.</div></details>
      <details><summary>Accommodation</summary><div class="acc-body">A list of recommended hotels near the venue will be published here.</div></details>
      <details><summary>Getting around</summary><div class="acc-body">Rabat has a modern tramway, and taxis are widely available. Morocco's high-speed train links Rabat to Casablanca and Tangier.</div></details>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/pages/venue.blade.php ENDPATH**/ ?>