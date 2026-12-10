<?php
    // Route name without the 'en.' prefix, so active states work in both languages.
    $current = preg_replace('/^en\./', '', (string) request()->route()?->getName());
    $hasBlog = \App\Support\BlogRepository::hasPosts();
?>
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="<?php echo e(lr('home')); ?>">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="<?php echo e(config('site.brand')); ?>" style="max-height:48px;width:auto;">
                </a>

                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item">
                                <a class="nav-link <?php echo e($current === 'home' ? 'active' : ''); ?>" href="<?php echo e(lr('home')); ?>"><?php echo e(__('nav.home')); ?></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e($current === 'about' ? 'active' : ''); ?>" href="<?php echo e(lr('about')); ?>"><?php echo e(__('nav.about')); ?></a>
                            </li>
                            <li class="nav-item submenu">
                                <a class="nav-link <?php echo e(str_starts_with((string) $current, 'services.') ? 'active' : ''); ?>" href="#"><?php echo e(__('nav.services')); ?></a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="<?php echo e(lr('services.implants')); ?>"><?php echo e(__('nav.implants')); ?></a></li>
                                    <li class="nav-item"><a class="nav-link" href="<?php echo e(lr('services.aligners')); ?>"><?php echo e(__('nav.aligners')); ?></a></li>
                                </ul>
                            </li>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasBlog): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(str_starts_with((string) $current, 'blog.') ? 'active' : ''); ?>" href="<?php echo e(lr('blog.index')); ?>"><?php echo e(__('nav.blog')); ?></a>
                            </li>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e($current === 'contact' ? 'active' : ''); ?>" href="<?php echo e(lr('contact')); ?>"><?php echo e(__('nav.contact')); ?></a>
                            </li>
                        </ul>
                    </div>
                    <div class="contact-now-box d-inline-flex">
                        <div class="icon-box">
                            <img src="<?php echo e(asset('images/icon-phone-header.svg')); ?>" alt="">
                        </div>
                        <div class="contact-now-box-content">
                            <p><?php echo e(__('nav.need_help')); ?></p>
                            <h3><a href="tel:<?php echo e(config('site.contact.phone_e164')); ?>" style="color:inherit;text-decoration:none;"><?php echo e(config('site.contact.phone_display')); ?></a></h3>
                        </div>
                    </div>
                </div>

                
                <div class="language-switcher d-flex align-items-center" style="margin-left:12px;gap:6px;white-space:nowrap;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('site.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $altUrl = localized_url(request()->route(), $code); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app()->getLocale() === $code): ?>
                            <span style="font-weight:700;font-size:13px;text-transform:uppercase;color:#b8943a;"><?php echo e($code === 'el' ? 'ΕΛ' : 'EN'); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($altUrl ?? ($code === 'en' ? route('en.home') : route('home'))); ?>" hreflang="<?php echo e($code); ?>" lang="<?php echo e($code); ?>"
                               style="font-size:13px;text-transform:uppercase;color:#555;text-decoration:none;"
                               title="<?php echo e($label); ?>"><?php echo e($code === 'el' ? 'ΕΛ' : 'EN'); ?></a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $loop->last): ?><span style="color:#ccc;">|</span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/header.blade.php ENDPATH**/ ?>