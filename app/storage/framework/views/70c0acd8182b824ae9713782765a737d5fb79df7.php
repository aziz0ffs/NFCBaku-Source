<?php
    $librariesToInclude = [];
?>

<?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(isset($link->custom_html) && isset($link->include_libraries) && $link->custom_html && is_array($link->include_libraries)): ?>
        <?php $__currentLoopData = $link->include_libraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $library => $include): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($include): ?>
                <?php
                    $librariesToInclude[$library] = true;
                ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__currentLoopData = $librariesToInclude; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $library => $include): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php switch($library):

        case ('jquery'): ?>
            <?php if (! $__env->hasRenderedOnce('7e478b49-e66a-4b51-8ba9-e35fa7211cf9')): $__env->markAsRenderedOnce('7e478b49-e66a-4b51-8ba9-e35fa7211cf9'); ?>
                <?php $__env->startPush('linkstack-head'); ?>
                    <script src="<?php echo e(asset('assets/external-dependencies/jquery-3.4.1.min.js')); ?>"></script>
                <?php $__env->stopPush(); ?>
            <?php endif; ?>
        <?php break; ?>

        <?php case ('sweetalert'): ?>
            <?php if (! $__env->hasRenderedOnce('240f9809-0fb2-480f-8536-9a85af640c8f')): $__env->markAsRenderedOnce('240f9809-0fb2-480f-8536-9a85af640c8f'); ?>
                <?php $__env->startPush('linkstack-head'); ?>
                    <script src="<?php echo e(asset('assets/external-dependencies/sweetalert2.min.js')); ?>"></script>
                <?php $__env->stopPush(); ?>
            <?php endif; ?>
        <?php break; ?>

    <?php endswitch; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<?php /* For debugging purposes, you can add a script to the end of the body that logs the inclusion of each library: */ ?>
<?php /**PATH /htdocs/resources/views/linkstack/modules/block-libraries.blade.php ENDPATH**/ ?>