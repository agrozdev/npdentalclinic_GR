<?php
    $waNumber = config('site.contact.whatsapp_e164');
    $waMsg = rawurlencode('Hello NP Dental Clinic, I have a question about ' . ($whatsappTopic ?? 'treatment'));
?>
<section class="final-cta-section">
    <div class="container">
        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e($title); ?></h2>
        <p class="wow fadeInUp" data-wow-delay="0.2s"><?php echo e($subtitle); ?></p>
        <div class="wow fadeInUp" data-wow-delay="0.4s">
            <a href="<?php echo e(lr('contact')); ?>" class="btn-default"><?php echo e($primary); ?></a>
            <a href="https://wa.me/<?php echo e($waNumber); ?>?text=<?php echo e($waMsg); ?>" target="_blank" rel="noopener" class="btn-default btn-whatsapp">
                <i class="fa-brands fa-whatsapp"></i>&nbsp; <?php echo e($secondary); ?>

            </a>
        </div>
    </div>
</section>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/final-cta.blade.php ENDPATH**/ ?>