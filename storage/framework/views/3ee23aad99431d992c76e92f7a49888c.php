<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="<?php echo e(route('home')); ?>">Home</a> / <?php echo e($title); ?></div>
    <h1><?php echo e($title); ?></h1>
    <?php if(isset($subtitle)): ?><p><?php echo e($subtitle); ?></p><?php endif; ?>
  </div>
</section>
<?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/partials/page-hero.blade.php ENDPATH**/ ?>