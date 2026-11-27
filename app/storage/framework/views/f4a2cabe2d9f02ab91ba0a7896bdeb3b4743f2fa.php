<meta charset="utf-8">


<?php
  $relMe = "mastodon, firefish, streams, friendica";
  $relMeList = explode(', ', $relMe);
?>

<?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php if(in_array($link->name, $relMeList)): ?>
    <link href="<?php echo e($link->link); ?>" rel="me">
  <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if(env('CUSTOM_META_TAGS') == 'true'): ?>
  <?php echo $__env->make('layouts.meta', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php else: ?>
  <meta name="description" content="<?php echo e(strip_tags($userinfo->littlelink_description)); ?>">
  <meta name="author" content="<?php echo e($userinfo->name); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php endif; ?>

<!--#### BEGIN Meta Tags social media preview images  ####-->
  <!-- This shows a preview for title, description and avatar image of users profiles if shared on social media sites -->

    <!-- Facebook Meta Tags -->
    <meta property="og:url" content="<?php echo e(url('')); ?>/<?php echo e("@" . $littlelink_name); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo e($userinfo->name); ?>">
    <meta property="og:description" content="<?php echo e(strip_tags($userinfo->littlelink_description)); ?>">
    <?php if(file_exists(base_path(findAvatar($userinfo->id)))): ?>
    <meta property="og:image" content="<?php echo e(url(findAvatar($userinfo->id))); ?>">
    <?php elseif(file_exists(base_path("assets/linkstack/images/").findFile('avatar'))): ?>
    <meta property="og:image" content="<?php echo e(url("assets/linkstack/images/")."/".findFile('avatar')); ?>">
    <?php else: ?>
    <meta property="og:image" content="<?php echo e(asset('assets/linkstack/images/logo.svg')); ?>">
    <?php endif; ?>

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="<?php echo e(url('')); ?>/<?php echo e("@" . $littlelink_name); ?>">
    <meta property="twitter:url" content="<?php echo e(url('')); ?>/<?php echo e("@" . $littlelink_name); ?>">
    <meta name="twitter:title" content="<?php echo e($userinfo->littlelink_name); ?>">
    <meta name="twitter:description" content="<?php echo e(strip_tags($userinfo->littlelink_description)); ?>">
    <?php if(file_exists(base_path(findAvatar($userinfo->id)))): ?>
    <meta name="twitter:image" content="<?php echo e(url(findAvatar($userinfo->id))); ?>">
    <?php elseif(file_exists(base_path("assets/linkstack/images/").findFile('avatar'))): ?>
    <meta name="twitter:image" content="<?php echo e(url("assets/linkstack/images/")."/".findFile('avatar')); ?>">
    <?php else: ?>
    <meta name="twitter:image" content="<?php echo e(asset('assets/linkstack/images/logo.svg')); ?>">
    <?php endif; ?>

<!--#### END Meta Tags social media preview images  ####-->

<?php if(config('advanced-config.linkstack_title') != '' and env('HOME_URL') === ''): ?>
<title><?php echo e($userinfo->name); ?> <?php echo e(config('advanced-config.linkstack_title')); ?></title>
<?php elseif(env('CUSTOM_META_TAGS') == 'true' and config('advanced-config.title') != ''): ?>
<title><?php echo e(config('advanced-config.title')); ?></title>
<?php elseif(env('HOME_URL') != ''): ?>
<title><?php echo e($userinfo->name); ?></title>
<?php else: ?>
<title><?php echo e($userinfo->name); ?> 🔗 <?php echo e(config('app.name')); ?> </title>
<?php endif; ?>

<?php echo $__env->make('components.favicon', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('components.favicon-extension', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php if(file_exists(base_path("assets/linkstack/images/").findFile('favicon'))): ?>
<link rel="icon" type="image/png" href="<?php echo e(asset('assets/linkstack/images/'.findFile('favicon'))); ?>">
<?php else: ?>
<link rel="icon" type="image/svg+xml" href="<?php echo e(asset('assets/linkstack/images/logo.svg')); ?>">
<?php endif; ?>

<?php echo $__env->make('layouts.analytics', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /htdocs/resources/views/linkstack/modules/meta.blade.php ENDPATH**/ ?>