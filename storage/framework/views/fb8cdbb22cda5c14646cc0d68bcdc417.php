<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php if (! empty(trim($__env->yieldContent('title')))): ?><?php echo $__env->yieldContent('title'); ?> | IC2S 2027 <?php else: ?> IC2S 2027 | International Conference · Rabat, 3–4 May 2027 <?php endif; ?></title>
  <meta name="description" content="<?php echo $__env->yieldContent('description', config('ic2s.description')); ?>">
  <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('assets/img/favicon.svg')); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
</head>
<body data-page="<?php echo e(Route::currentRouteName()); ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<main id="main">
<?php echo $__env->yieldContent('content'); ?>
</main>
<?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH /home/vagrant/code/IC2S/ic2s-website/resources/views/layouts/app.blade.php ENDPATH**/ ?>