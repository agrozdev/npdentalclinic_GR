<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque"><?php echo e($title); ?></h1>
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo e(lr('home')); ?>"><?php echo e(__('nav.home')); ?></a></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($parent)): ?>
                                <li class="breadcrumb-item"><a href="<?php echo e($parent['url']); ?>"><?php echo e($parent['label']); ?></a></li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo e($breadcrumb ?? $title); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/page-header.blade.php ENDPATH**/ ?>