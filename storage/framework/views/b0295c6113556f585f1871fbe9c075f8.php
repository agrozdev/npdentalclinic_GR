<?php $__env->startSection('content'); ?>

    
    <div class="hero">
        <div class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content">
                            <div class="section-title">
                                <h3 class="wow fadeInUp"><?php echo e(__('home.hero.eyebrow')); ?></h3>
                                <h1 data-cursor="-opaque"><?php echo e(__('home.hero.title')); ?></h1>
                                <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo e(__('home.hero.subtitle')); ?></p>
                            </div>

                            <div class="hero-content-body">
                                <div class="hero-counter-box">
                                    <h2><?php echo e(__('home.hero.stat_1_value')); ?></h2>
                                    <p><?php echo e(__('home.hero.stat_1_label')); ?></p>
                                </div>
                                <div class="hero-counter-box">
                                    <h2><?php echo e(__('home.hero.stat_2_value')); ?></h2>
                                    <p><?php echo e(__('home.hero.stat_2_label')); ?></p>
                                </div>
                                <div class="hero-counter-box">
                                    <h2><?php echo e(__('home.hero.stat_3_value')); ?></h2>
                                    <p><?php echo e(__('home.hero.stat_3_label')); ?></p>
                                </div>
                            </div>

                            <div class="hero-content-footer wow fadeInUp" data-wow-delay="0.5s">
                                <a href="<?php echo e(lr('contact')); ?>" class="btn-default"><?php echo e(__('cta.book_consultation')); ?></a>
                                <a href="<?php echo e(lr('services.implants')); ?>" class="btn-default btn-highlighted"><?php echo e(__('cta.view_implants')); ?></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="hero-image">
                            <div class="hero-img">
                                <figure class="image-anime reveal">
                                    <img src="<?php echo e(asset('images/npdental-hero-image.jpg')); ?>" alt="<?php echo e(config('site.brand')); ?> clinic" width="554" height="608" fetchpriority="high" decoding="async">
                                </figure>
                            </div>
                            <div class="company-service-rating">
                                <div class="company-rating-icon">
                                    <ul>
                                        <li>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                            <i class="fa-solid fa-star"></i>
                                        </li>
                                    </ul>
                                </div>
                                <div class="company-rating-content">
                                    <h3><?php echo e(__('home.hero.rating_title')); ?></h3>
                                    <p><?php echo e(__('home.hero.rating_text')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php echo $__env->make('partials.cta-strip', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="about-image">
                        <div class="about-img">
                            <figure class="image-anime">
                                <img src="<?php echo e(asset('images/dental-quality.jpg')); ?>" alt="<?php echo e(__('home.why.image_alt')); ?>" width="602" height="668" loading="lazy" decoding="async">
                            </figure>
                        </div>
                        <div class="company-experience has-bg-image" style="background-image: url('<?php echo e(asset('images/dental-experience.jpg')); ?>');">
                            <div class="company-experience-box">
                                <div class="company-experience-counter">
                                    <h2><span class="counter">15</span>+</h2>
                                </div>
                                <div class="company-experience-content">
                                    <p><?php echo e(__('home.about.eyebrow')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="about-us-content">
                        <div class="section-title">
                            <h3 class="wow fadeInUp"><?php echo e(__('home.about.eyebrow')); ?></h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('home.about.title')); ?></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.25s"><?php echo e(__('home.about.lead')); ?></p>
                        </div>

                        <div class="about-us-body wow fadeInUp" data-wow-delay="0.5s">
                            <div class="about-body-item">
                                <div class="about-counter">
                                    <h2><?php echo e(__('home.about.highlight_1_value')); ?></h2>
                                </div>
                                <div class="about-counter-content">
                                    <p><?php echo e(__('home.about.highlight_1_label')); ?></p>
                                </div>
                            </div>
                            <div class="about-body-item">
                                <div class="about-counter">
                                    <h2><?php echo e(__('home.about.highlight_2_value')); ?></h2>
                                </div>
                                <div class="about-counter-content">
                                    <p><?php echo e(__('home.about.highlight_2_label')); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="about-us-footer wow fadeInUp" data-wow-delay="0.75s">
                            <div class="about-us-footer-btn">
                                <a href="#why-choose-us" class="btn-default"><?php echo e(__('home.about.cta')); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <section class="featured-services">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('home.services.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('home.services.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('home.services.subtitle')); ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="featured-service-card wow fadeInUp">
                        <div class="service-cover">
                            <img src="<?php echo e(asset('images/dental-implants.jpg')); ?>" alt="<?php echo e(__('home.services.implants.title')); ?>" width="1200" height="800" loading="lazy" decoding="async">
                        </div>
                        <div class="service-body">
                            <h3><?php echo e(__('home.services.implants.title')); ?></h3>
                            <p><?php echo e(__('home.services.implants.lead')); ?></p>
                            <a href="<?php echo e(lr('services.implants')); ?>" class="btn-default"><?php echo e(__('home.services.implants.cta')); ?></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="featured-service-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="service-cover">
                            <img src="<?php echo e(asset('images/dental-aligners.jpg')); ?>" alt="<?php echo e(__('home.services.aligners.title')); ?>" width="1200" height="800" loading="lazy" decoding="async">
                        </div>
                        <div class="service-body">
                            <h3><?php echo e(__('home.services.aligners.title')); ?></h3>
                            <p><?php echo e(__('home.services.aligners.lead')); ?></p>
                            <a href="<?php echo e(lr('services.aligners')); ?>" class="btn-default"><?php echo e(__('home.services.aligners.cta')); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="why-choose-us" class="our-expertise section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-5">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('home.why.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('home.why.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('home.why.lead')); ?></p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="expertise-body">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('home.why.points'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="expertise-list-box wow fadeInUp" data-wow-delay="<?php echo e(0.25 + $i * 0.15); ?>s">
                                <div class="expertise-list-title">
                                    <h3><?php echo e($point['title']); ?></h3>
                                </div>
                                <div class="expertise-list-content">
                                    <p><?php echo e($point['text']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('home.team.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('home.team.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('home.team.subtitle')); ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('home.team.members'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="team-member-item wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                            <div class="team-image">
                                <figure class="image-anime">
                                    <img src="<?php echo e(asset($member['image'])); ?>" alt="<?php echo e($member['name']); ?> — <?php echo e($member['role']); ?>" width="360" height="325" loading="lazy" decoding="async">
                                </figure>
                            </div>
                            <div class="team-content">
                                <h3><?php echo e($member['name']); ?></h3>
                                <p><?php echo e($member['role']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('home.process.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('home.process.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('home.process.subtitle')); ?></p>
                    </div>
                </div>
            </div>
            <div class="process-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('home.process.steps'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="process-step wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                        <span class="process-number"><?php echo e($step['number']); ?></span>
                        <h3><?php echo e($step['title']); ?></h3>
                        <p><?php echo e($step['text']); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.final-cta', [
        'title' => __('home.final_cta.title'),
        'subtitle' => __('home.final_cta.subtitle'),
        'primary' => __('home.final_cta.primary'),
        'secondary' => __('home.final_cta.secondary'),
        'whatsappTopic' => 'dental treatment',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', [
    'title' => __('home.meta_title'),
    'description' => __('home.meta_description'),
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/home.blade.php ENDPATH**/ ?>