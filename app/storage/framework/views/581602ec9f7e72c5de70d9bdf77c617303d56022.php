<!DOCTYPE html>
<?php echo $__env->make('layouts.lang', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<head>
   <?php echo $__env->yieldPushContent('linkstack-head'); ?>
   <?php echo $__env->yieldPushContent('linkstack-head-end'); ?>
</head>
<body>
   <?php echo $__env->yieldPushContent('linkstack-body-start'); ?>
   <div class="container">
      <div class="row">
         <div class="column" style="margin-top: 5%">
            <?php echo $__env->yieldPushContent('linkstack-content'); ?>
         </div>
      </div>
   </div>
   <?php echo $__env->yieldPushContent('linkstack-body-end'); ?>
</body>
</html><?php /**PATH /htdocs/resources/views/linkstack/layout.blade.php ENDPATH**/ ?>