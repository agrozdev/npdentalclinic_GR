<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('partials.page-header', [
        'title' => __('legal.privacy.title'),
        'breadcrumb' => __('legal.privacy.breadcrumb'),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <section class="legal-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <p class="legal-meta"><?php echo e(__('legal.last_updated', ['date' => __('legal.updated_date')])); ?></p>

                    <?php echo $__env->make('legal.body.'.app()->getLocale().'.privacy', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', [
    'title' => __('legal.privacy.meta_title'),
    'description' => __('legal.privacy.meta_description'),
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/legal/privacy-policy.blade.php ENDPATH**/ ?>