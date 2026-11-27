        <!-- Your Image Here -->
        <?php if(file_exists(base_path(findAvatar($userinfo->id)))): ?>
        <img alt="avatar" id="avatar" class="rounded-avatar fadein" src="<?php echo e(url(findAvatar($userinfo->id))); ?>" height="128px" width="128px" style="object-fit: cover;">
        <?php elseif(file_exists(base_path("assets/linkstack/images/").findFile('avatar'))): ?>
        <img alt="avatar" id="avatar" class="fadein" src="<?php echo e(url("assets/linkstack/images/")."/".findFile('avatar')); ?>" height="128px" width="128px" style="object-fit: cover;">
        <?php else: ?>
        <img alt="avatar" id="avatar" class="fadein" src="<?php echo e(asset('assets/linkstack/images/logo.svg')); ?>" height="128px" style="width:auto;min-width:128px;object-fit: cover;">
        <?php endif; ?><?php /**PATH /htdocs/resources/views/linkstack/elements/avatar.blade.php ENDPATH**/ ?>