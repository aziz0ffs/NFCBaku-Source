<?php if(config('advanced-config.description') != ''): ?><meta name="description" content="<?php echo e(config('advanced-config.description')); ?>">
<?php elseif(Route::currentRouteName() != 'home'): ?><meta name="description" content="<?php echo e($userinfo->littlelink_description); ?>">
<?php else: ?><meta name="description" content="<?php echo e($cleaner_input); ?>"><?php endif; ?>

<?php if(config('advanced-config.author') != ''): ?><meta name="author" content="<?php echo e(config('advanced-config.author')); ?>">
<?php elseif(Route::currentRouteName() != 'home'): ?><meta name="author" content="<?php echo e($userinfo->name); ?>"><?php endif; ?>

<?php if(config('advanced-config.viewport') != ''): ?><meta name="viewport" content="<?php echo e(config('advanced-config.viewport')); ?>"/>
<?php else: ?><meta name="viewport" content="width=device-width, initial-scale=1"><?php endif; ?>

<?php if(config('advanced-config.robots') != ''): ?><meta name="robots" content="<?php echo e(config('advanced-config.robots')); ?>"><?php endif; ?>

<?php if(config('advanced-config.canonical_url') != ''): ?><link rel="canonical" href="<?php echo e(config('advanced-config.canonical_url')); ?>"><?php endif; ?>

<?php if(config('advanced-config.twitter_creator') != ''): ?><meta name="twitter:creator" content="<?php echo e(config('advanced-config.twitter_creator')); ?>"><?php endif; ?>
<?php /**PATH /htdocs/resources/views/layouts/meta.blade.php ENDPATH**/ ?>