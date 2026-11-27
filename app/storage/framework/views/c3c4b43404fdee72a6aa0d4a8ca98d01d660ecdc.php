<?php use App\Models\UserData; ?>

        <?php $icons = DB::table('links')->where('user_id', $userinfo->id)->where('button_id', 94)->get(); ?>
        <?php if(count($icons) > 0): ?>
        <div class="row fadein social-icon-div">
        <?php $__currentLoopData = $icons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="social-hover social-link" href="<?php echo e($icon->link); ?>" title="<?php echo e(ucfirst($icon->title)); ?>" aria-label="<?php echo e(ucfirst($icon->title)); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?>><i id="<?php echo e($icon->id); ?>" class="button-click dynamic-contrast social-icon fa-brands fa-<?php echo e($icon->title); ?>"></i></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?><?php /**PATH /htdocs/resources/views/linkstack/elements/icons.blade.php ENDPATH**/ ?>