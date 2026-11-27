<?php
// Theme Config
if (!function_exists('theme')) {
  function theme($key){
$key = trim($key);
$file = base_path('themes/' . $GLOBALS['themeName'] . '/config.php');
  if (file_exists($file)) {
    $config = include $file;
  if (isset($config[$key])) {
    return $config[$key];
}}
return null;}
}

// Theme Custom Asset
if (!function_exists('themeAsset')) {
function themeAsset($path){
$path = url('themes/' . $GLOBALS['themeName'] . '/extra/custom-assets/' . $path);
return $path;}
}

$customBackgroundExists = false;
?>

<?php $__currentLoopData = $information; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $GLOBALS['themeName'] = $info->theme; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if(theme('allow_custom_background') != "false"): ?>
<?php
$customBackgroundFile = findBackground($userinfo->id);
$customBackgroundPath = base_path('assets/img/background-img/'.$customBackgroundFile);
$customBackgroundURL = url('assets/img/background-img/'.$customBackgroundFile);
$customBackgroundExists = file_exists($customBackgroundPath)
?>

<?php if($customBackgroundExists == true): ?>
<style>
  body {
    background-image: url('<?php echo e($customBackgroundURL); ?>') !important;
    background-size: cover !important;
    background-attachment: fixed !important;
    background-repeat: no-repeat !important;
    background-position: center !important;
  }
</style>
<?php endif; ?>
<?php endif; ?>

<?php $__env->startPush('linkstack-head-end'); ?>
<?php if(theme('enable_custom_code') == "true" and theme('enable_custom_head') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true'): ?><?php echo $__env->make($GLOBALS['themeName'] . '.extra.custom-head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endif; ?>
<?php if($info->theme != '' and $info->theme != 'default'): ?>

  <!-- LinkStack Theme: "<?php echo e($info->theme); ?>" -->

  <!-- Theme details: -->
  <meta name="designer" href="<?php echo e(url('') . "/theme/@" . $littlelink_name); ?>" content="<?php echo e(url('') . "/theme/@" . $littlelink_name); ?>">

  <link rel="stylesheet" href="themes/<?php echo e($info->theme); ?>/share.button.css">
  <?php if(theme('use_default_buttons') == "true"): ?>
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/brands.css')); ?>">
  <?php else: ?>
  <link rel="stylesheet" href="themes/<?php echo e($info->theme); ?>/brands.css">
  <?php endif; ?>
  <link rel="stylesheet" href="themes/<?php echo e($info->theme); ?>/skeleton-auto.css">
<?php if(file_exists(base_path('themes/' . $info->theme . '/animations.css'))): ?>
  <link rel="stylesheet" href="<?php echo asset('themes/' . $info->theme . '/animations.css') ?>">
<?php else: ?>
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/animations.css')); ?>">
<?php endif; ?>

<?php else: ?>
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/share.button.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/animations.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/brands.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/linkstack/css/skeleton-auto.css')); ?>">
<?php endif; ?>
<style>.container{word-break: break-word;}</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('linkstack-body-start'); ?>
<?php if(theme('enable_custom_code') == "true" and theme('enable_custom_body') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true'): ?><?php echo $__env->make($GLOBALS['themeName'] . '.extra.custom-body', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endif; ?>

<?php if($info->theme != '' and $info->theme != 'default'): ?>
    <!-- Enables parallax background animations -->
    <div class="background-container">
    <section class="parallax-background">
      <div id="object1" class="object1"></div>
      <div id="object2" class="object2"></div>
      <div id="object3" class="object3"></div>
      <div id="object4" class="object4"></div>
      <div id="object5" class="object5"></div>
      <div id="object6" class="object6"></div>
      <div id="object7" class="object7"></div>
      <div id="object8" class="object8"></div>
      <div id="object9" class="object9"></div>
      <div id="object10" class="object10"></div>
      <div id="object11" class="object11"></div>
      <div id="object12" class="object12"></div>
    </section>
    </div>
    <!-- End of parallax background animations -->
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('linkstack-body-end'); ?>
<?php if(theme('enable_custom_code') == "true" and theme('enable_custom_body_end') == "true" and env('ALLOW_CUSTOM_CODE_IN_THEMES') == 'true'): ?><?php echo $__env->make($GLOBALS['themeName'] . '.extra.custom-body-end', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php endif; ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('linkstack.modules.dynamic-contrast', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /htdocs/resources/views/linkstack/modules/theme.blade.php ENDPATH**/ ?>