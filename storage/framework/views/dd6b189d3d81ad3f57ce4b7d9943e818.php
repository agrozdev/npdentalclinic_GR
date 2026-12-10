<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="about-footer">
                    <div class="footer-logo">
                        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="<?php echo e(config('site.brand')); ?>" style="max-height:56px;width:auto;background:#fff;padding:8px 12px;border-radius:8px;">
                    </div>
                    <div class="about-footer-content">
                        <p><?php echo e(__('footer.about_blurb')); ?></p>
                    </div>
                    <div class="footer-contact-content">
                        <h3><a href="mailto:<?php echo e(config('site.contact.email')); ?>" style="color:inherit;text-decoration:none;"><?php echo e(config('site.contact.email')); ?></a></h3>
                        <h3><a href="tel:<?php echo e(config('site.contact.phone_e164')); ?>" style="color:inherit;text-decoration:none;"><?php echo e(config('site.contact.phone_display')); ?></a></h3>
                        <address style="font-style:normal;margin-top:12px;opacity:.85;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('site.contact.address_lines'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php echo e($line); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->last): ?><br><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </address>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <div class="footer-links">
                    <h3><?php echo e(__('footer.quick_links')); ?></h3>
                    <ul>
                        <li><a href="<?php echo e(lr('home')); ?>"><?php echo e(__('nav.home')); ?></a></li>
                        <li><a href="<?php echo e(lr('about')); ?>"><?php echo e(__('nav.about')); ?></a></li>
                        <li><a href="<?php echo e(lr('services.implants')); ?>"><?php echo e(__('nav.implants')); ?></a></li>
                        <li><a href="<?php echo e(lr('services.aligners')); ?>"><?php echo e(__('nav.aligners')); ?></a></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\App\Support\BlogRepository::hasPosts()): ?>
                            <li><a href="<?php echo e(lr('blog.index')); ?>"><?php echo e(__('nav.blog')); ?></a></li>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <li><a href="<?php echo e(lr('contact')); ?>"><?php echo e(__('nav.contact')); ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 col-12">
                <div class="footer-links">
                    <h3><?php echo e(__('footer.our_services')); ?></h3>
                    <ul>
                        <li><a href="<?php echo e(lr('services.implants')); ?>"><?php echo e(__('nav.implants')); ?></a></li>
                        <li><a href="<?php echo e(lr('services.aligners')); ?>"><?php echo e(__('nav.aligners')); ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-5 col-12">
                <div class="footer-links">
                    <h3><?php echo e(__('footer.opening_hours')); ?></h3>
                    <ul>
                        <li><?php echo e(__('footer.hours')); ?></li>
                    </ul>
                    <h3 style="margin-top: 28px;"><?php echo e(__('footer.legal')); ?></h3>
                    <ul>
                        <li><a href="<?php echo e(lr('legal.cookie')); ?>"><?php echo e(__('footer.cookie_policy')); ?></a></li>
                        <li><a href="<?php echo e(lr('legal.privacy')); ?>"><?php echo e(__('footer.privacy_policy')); ?></a></li>
                        <li><a href="<?php echo e(lr('legal.terms')); ?>"><?php echo e(__('footer.terms')); ?></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="footer-copyright-text">
                        <p><?php echo e(__('footer.copyright', ['year' => date('Y')])); ?></p>
                        <p style="margin-top:4px;font-size:0.8em;opacity:0.75;">Crafted by <a href="https://www.grozdevdigital.com/" target="_blank" rel="noopener" style="color:inherit;text-decoration:underline;">Grozdev Digital</a></p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="footer-privacy-policy">
                        <ul>
                            <li><a href="<?php echo e(lr('legal.terms')); ?>"><?php echo e(__('footer.terms')); ?></a></li>
                            <li><a href="<?php echo e(lr('legal.privacy')); ?>"><?php echo e(__('footer.privacy_policy')); ?></a></li>
                            <li><a href="<?php echo e(lr('legal.cookie')); ?>"><?php echo e(__('footer.cookie_policy')); ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/footer.blade.php ENDPATH**/ ?>