<div class="topbar">
  <div class="container">
    <div>
      <span>📅 3 – 4 May 2027</span>
      <span>📍 SUPMTI Rabat, Morocco</span>
    </div>
    <div><a href="<?php echo e(route('call-for-papers')); ?>">Call for Papers — coming soon</a></div>
  </div>
</div>
<header class="site-header">
  <div class="flag-ribbon" aria-hidden="true"></div>
  <div class="container">
    <a class="brand" href="<?php echo e(route('home')); ?>" aria-label="IC2S 2027 home">
      <img src="<?php echo e(asset('assets/img/logo-ic2s.svg')); ?>" alt="">
      <span class="brand-text"><strong>IC2S 2027</strong><small>Rabat · Morocco &amp; Senegal</small></span>
    </a>
    <button class="nav-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="main-nav"><span></span></button>
    <nav class="main-nav" id="main-nav" aria-label="Main">
      <ul>
        <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>
        <li><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About</a></li>
        <li><a href="<?php echo e(route('tracks')); ?>" class="<?php echo e(request()->routeIs('tracks') ? 'active' : ''); ?>">Research Tracks</a></li>
        <li class="has-sub"><a href="<?php echo e(route('call-for-papers')); ?>" class="<?php echo e(request()->routeIs('call-for-papers') ? 'active' : ''); ?>">Authors</a>
          <ul class="sub-menu">
            <li><a href="<?php echo e(route('call-for-papers')); ?>" class="<?php echo e(request()->routeIs('call-for-papers') ? 'active' : ''); ?>">Call for Papers</a></li>
            <li><a href="<?php echo e(route('call-for-papers')); ?>#guidelines">Author Guidelines</a></li>
            <li><a href="<?php echo e(route('important-dates')); ?>" class="<?php echo e(request()->routeIs('important-dates') ? 'active' : ''); ?>">Important Dates</a></li>
          </ul>
        </li>
        <li><a href="<?php echo e(route('committees')); ?>" class="<?php echo e(request()->routeIs('committees') ? 'active' : ''); ?>">Committees</a></li>
        <li><a href="<?php echo e(route('program')); ?>" class="<?php echo e(request()->routeIs('program') ? 'active' : ''); ?>">Program</a></li>
        <li><a href="<?php echo e(route('past-events')); ?>" class="<?php echo e(request()->routeIs('past-events') ? 'active' : ''); ?>">Past Events</a></li>
        <li><a href="<?php echo e(route('registration')); ?>" class="<?php echo e(request()->routeIs('registration') ? 'active' : ''); ?>">Registration</a></li>
        <li><a href="<?php echo e(route('venue')); ?>" class="<?php echo e(request()->routeIs('venue') ? 'active' : ''); ?>">Venue</a></li>
        <li><a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact</a></li>
        <li><a class="btn btn-primary" href="<?php echo e(route('call-for-papers')); ?>#submit">Submit a Paper</a></li>
      </ul>
    </nav>
  </div>
</header>
<?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/partials/header.blade.php ENDPATH**/ ?>