<?php use App\Models\UserData; ?>

        <?php 
        $initial = 1; 
        ?>

        <?php echo $__env->make('linkstack.modules.block-libraries', ['links' => $links], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(isset($link->custom_html) && $link->custom_html): ?>
            <?php if(isset($link->ignore_container) && $link->ignore_container): ?>
            </div></div></div>
            <?php endif; ?>
                <?php setBlockAssetContext($link->type); ?>
                <?php echo $__env->make('blocks::' . $link->type . '.display', ['link' => $link, 'initial' => $initial++], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php if(isset($link->ignore_container) && $link->ignore_container): ?>
            <div class="container"><div class="row"><div class="column">
            <?php endif; ?>
        <?php else: ?>
            <?php switch($link->name):
                case ('icon'): ?>
                    <?php break; ?>
                <?php case ('vcard'): ?>
                    <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-default button-click button-hover icon-hover" rel="noopener noreferrer nofollow noindex" href="<?php echo e(route('vcard') . '/' . $link->id); ?>"><img alt="<?php echo e($link->name); ?>" class="icon hvr-icon" src="<?php if(theme('use_custom_icons') == "true"): ?><?php echo e(url('themes/' . $GLOBALS['themeName'] . '/extra/custom-icons')); ?>/vcard<?php echo e(theme('custom_icon_extension')); ?> <?php else: ?><?php echo e(asset('\/assets/linkstack/icons\/')); ?>vcard.svg <?php endif; ?>"></i><?php echo e($link->title); ?></a></div>
                        <?php break; ?>
                <?php case ('phone'): ?>
                <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-default button-click button-hover icon-hover" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>"><img alt="<?php echo e($link->name); ?>" class="icon hvr-icon" src="<?php if(theme('use_custom_icons') == "true"): ?><?php echo e(url('themes/' . $GLOBALS['themeName'] . '/extra/custom-icons')); ?>/phone<?php echo e(theme('custom_icon_extension')); ?> <?php else: ?><?php echo e(asset('\/assets/linkstack/icons\/')); ?>phone.svg <?php endif; ?>"></i><?php echo e($link->title); ?></a></div>
                    <?php break; ?>
                <?php case ('custom'): ?>
                  <?php if($link->custom_css === "" or $link->custom_css === "NULL" or (theme('allow_custom_buttons') == "false")): ?>
                   <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-custom button-click button-hover icon-hover" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?> ><i style="color: <?php echo e($link->custom_icon); ?>" class="icon hvr-icon fa <?php echo e($link->custom_icon); ?>"></i><?php echo e($link->title); ?></a></div>
                      <?php break; ?>
                   <?php elseif($link->custom_css != ""): ?>
                   <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-custom button-click button-hover icon-hover" style="<?php echo e($link->custom_css); ?>" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?> ><i style="color: <?php echo e($link->custom_icon); ?>" class="icon hvr-icon fa <?php echo e($link->custom_icon); ?>"></i><?php echo e($link->title); ?></a></div>
                      <?php break; ?>
                    <?php endif; ?>
                <?php case ('custom_website'): ?>
                   <?php if($link->custom_css === "" or $link->custom_css === "NULL" or (theme('allow_custom_buttons') == "false")): ?>
                     <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-custom_website button-click button-hover icon-hover" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?> ><img alt="<?php echo e($link->name); ?>" class="icon hvr-icon" src="<?php if(file_exists(base_path("assets/favicon/icons/").localIcon($link->id))): ?><?php echo e(url('assets/favicon/icons/'.localIcon($link->id))); ?><?php else: ?><?php echo e(getFavIcon($link->id)); ?><?php endif; ?>" onerror="this.onerror=null; this.src='<?php echo e(asset('assets/linkstack/icons/website.svg')); ?>';"><?php echo e($link->title); ?></a></div>
                       <?php break; ?>
                   <?php elseif($link->custom_css != ""): ?>
                    <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-custom_website button-click button-hover icon-hover" style="<?php echo e($link->custom_css); ?>" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?> ><img alt="<?php echo e($link->name); ?>" class="icon hvr-icon" src="<?php if(file_exists(base_path("assets/favicon/icons/").localIcon($link->id))): ?><?php echo e(url('assets/favicon/icons/'.localIcon($link->id))); ?><?php else: ?><?php echo e(getFavIcon($link->id)); ?><?php endif; ?>" onerror="this.onerror=null; this.src='<?php echo e(asset('assets/linkstack/icons/website.svg')); ?>';"><?php echo e($link->title); ?></a></div>
                     <?php break; ?>
                   <?php endif; ?>
                   <?php default: ?>
                <div style="--delay: <?php echo e($initial++); ?>s" class="button-entrance"><a id="<?php echo e($link->id); ?>" class="button button-<?php echo e($link->name); ?> button-click button-hover icon-hover" rel="noopener noreferrer nofollow noindex" href="<?php echo e($link->link); ?>" <?php if((UserData::getData($userinfo->id, 'links-new-tab') != false)): ?>target="_blank"<?php endif; ?> ><img alt="<?php echo e($link->name); ?>" class="icon hvr-icon" src="<?php if(theme('use_custom_icons') == "true"): ?><?php echo e(url('themes/' . $GLOBALS['themeName'] . '/extra/custom-icons')); ?>/<?php echo e(str_replace('default ','',$link->name)); ?><?php echo e(theme('custom_icon_extension')); ?> <?php else: ?><?php echo e(asset('\/assets/linkstack/icons\/') . str_replace('default ','',$link->name)); ?>.svg <?php endif; ?>"><?php echo e($link->title); ?></a></div>
            <?php endswitch; ?>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function handleClickOrTouch(event) {
                if (event.target.classList.contains('button-click')) {
                    var id = event.target.id;
                    if (!sessionStorage.getItem('clicked-' + id)) {
                        var url = '<?php echo e(route("clickNumber")); ?>/' + id;
                        fetch(url, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                        });
                        sessionStorage.setItem('clicked-' + id, 'true');
                    }
                }
            }
    
            document.addEventListener('mousedown', function (event) {
                if (event.button === 0 || event.button === 1) {
                    handleClickOrTouch(event);
                }
            });
    
            document.addEventListener('touchstart', handleClickOrTouch);
        });
    </script><?php /**PATH /htdocs/resources/views/linkstack/elements/buttons.blade.php ENDPATH**/ ?>