<!-- Custom icons font-awesome -->
<style><?php echo str_replace('../', 'studio/', file_get_contents(base_path("assets/external-dependencies/fontawesome.css"))); ?></style>

<?php echo $__env->make('layouts.fonts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<style><?php echo file_get_contents(base_path("assets/linkstack/css/normalize.css")); ?></style>
<style><?php echo file_get_contents(base_path("assets/linkstack/css/animate.css")); ?></style>

<script><?php echo file_get_contents(base_path("assets/js/dynamic-contrast.min.js")); ?></script>
<script><?php echo file_get_contents(base_path("assets/js/jquery.min.js")); ?></script><?php /**PATH /htdocs/resources/views/linkstack/modules/assets.blade.php ENDPATH**/ ?>