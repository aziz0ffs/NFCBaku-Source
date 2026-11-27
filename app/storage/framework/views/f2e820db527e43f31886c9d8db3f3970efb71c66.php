<label for='button' class='form-label'><?php echo e(__('messages.Select a predefined site')); ?></label>
<?php use App\Models\Button; $button = Button::find($button_id); if(isset($button->name)){$buttonName = $button->name;}else{$buttonName = 0;} ?>

<select name='button' class='form-control'>
        <?php if($buttonName != 0): ?><option value='<?php echo e($buttonName); ?>'><?php echo e(ucfirst($buttonName)); ?></option><?php endif; ?>
    <?php $__currentLoopData = $buttons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($b["exclude"] != true): ?>
        <option class='button button-<?php echo e($b["name"]); ?>' value='<?php echo e($b["name"]); ?>' <?php echo e($b["selected"] == true ? "selected" : ""); ?>><?php echo e($b["title"]); ?></option>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>

<label for='title' class='form-label'><?php echo e(__('messages.Custom Title')); ?></label>
<input type='text' name='title' value='<?php echo e($title); ?>' class='form-control' />
<span class='small text-muted'><?php echo e(__('messages.Leave blank for default title')); ?></span><br>

<label for='link' class='form-label'><?php echo e(__('messages.URL')); ?></label>
<input type='url' name='link' value='<?php echo e($link); ?>' class='form-control' required />
<span class='small text-muted'><?php echo e(__('messages.Enter the link URL')); ?></span>

<?php /**PATH /htdocs/resources/views/components/pageitems/predefined-form.blade.php ENDPATH**/ ?>