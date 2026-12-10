<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('partials.page-header', [
        'title' => __('about.hero_title'),
        'breadcrumb' => __('about.breadcrumb'),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php $__env->startPush('scripts'); ?>
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => rtrim(url('/'), '/') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('about.breadcrumb'), 'item' => url()->current()],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

    </script>
    <?php $__env->stopPush(); ?>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <figure class="image-anime" style="border-radius:18px;overflow:hidden;">
                        <img src="<?php echo e(asset('images/dental-quality.jpg')); ?>" alt="<?php echo e(config('site.brand')); ?> clinic in Bulgaria" style="width:100%;height:auto;display:block;">
                    </figure>
                </div>
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.intro.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.intro.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.intro.lead_1')); ?></p>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.4s"><?php echo e(__('about.intro.lead_2')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.mission.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.mission.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.mission.lead')); ?></p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('about.mission.pillars'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pillar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-4">
                        <div class="expertise-list-box wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s" style="height:100%;">
                            <div class="expertise-list-title"><h3><?php echo e($pillar['title']); ?></h3></div>
                            <div class="expertise-list-content"><p><?php echo e($pillar['text']); ?></p></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.history.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.history.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.history.lead')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-md-4 col-6">
                            <div class="process-step wow fadeInUp" style="text-align:center;">
                                <span class="process-number"><?php echo e(__('about.history.highlight_1_value')); ?></span>
                                <p><?php echo e(__('about.history.highlight_1_label')); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="process-step wow fadeInUp" data-wow-delay="0.15s" style="text-align:center;">
                                <span class="process-number"><?php echo e(__('about.history.highlight_2_value')); ?></span>
                                <p><?php echo e(__('about.history.highlight_2_label')); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <div class="process-step wow fadeInUp" data-wow-delay="0.3s" style="text-align:center;">
                                <span class="process-number"><?php echo e(__('about.history.highlight_3_value')); ?></span>
                                <p><?php echo e(__('about.history.highlight_3_label')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.team.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.team.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.team.lead')); ?></p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('about.team.members'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="team-member-item featured-service-card wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($member['image'])): ?>
                                <div class="team-image">
                                    <figure class="image-anime">
                                        <img src="<?php echo e(asset($member['image'])); ?>" alt="<?php echo e($member['name']); ?> — <?php echo e($member['role']); ?>" width="360" height="325" loading="lazy" decoding="async">
                                    </figure>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="service-body">
                                <h3><?php echo e($member['name']); ?></h3>
                                <p style="color:#0f766e;font-weight:600;margin-bottom:8px;"><?php echo e($member['role']); ?></p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($member['experience'])): ?>
                                    <div style="margin-bottom:14px;">
                                        <span style="display:inline-block;background:#0f766e;color:#fff;font-weight:600;font-size:0.85rem;line-height:1.2;padding:5px 14px;border-radius:999px;"><?php echo e($member['experience']); ?></span>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <p><?php echo e($member['bio']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.specialisms.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.specialisms.title')); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('about.specialisms.items'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="service-item wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                            <div class="service-header">
                                <div class="service-item-box">
                                    <div class="icon-box">
                                        <img src="<?php echo e(asset('images/icon-service-' . ($i + 1) . '.svg')); ?>" alt="">
                                    </div>
                                    <div class="service-item-content">
                                        <h3><?php echo e($item['title']); ?></h3>
                                    </div>
                                </div>
                            </div>
                            <div class="service-body">
                                <p><?php echo e($item['text']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.quality.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.quality.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.quality.lead')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="quality-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('about.quality.list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($item); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('about.visit.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('about.visit.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('about.visit.lead')); ?></p>
                    </div>
                </div>
            </div>
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="contact-us-item wow fadeInUp" style="margin-bottom:20px;">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-location-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('about.visit.address_label')); ?></h3>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('site.contact.address_lines'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p><?php echo e($line); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div class="contact-us-item wow fadeInUp" data-wow-delay="0.15s" style="margin-bottom:20px;">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-phone-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('about.visit.phone_label')); ?></h3>
                            <p><a href="tel:<?php echo e(config('site.contact.phone_e164')); ?>" style="color:inherit;"><?php echo e(config('site.contact.phone_display')); ?></a></p>
                            <p><a href="https://wa.me/<?php echo e(config('site.contact.whatsapp_e164')); ?>" target="_blank" rel="noopener" style="color:#25D366;font-weight:600;"><i class="fa-brands fa-whatsapp"></i>&nbsp; <?php echo e(__('cta.whatsapp')); ?></a></p>
                        </div>
                    </div>
                    <div class="contact-us-item wow fadeInUp" data-wow-delay="0.3s" style="margin-bottom:20px;">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-watch-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('about.visit.hours_label')); ?></h3>
                            <p><?php echo e(__('footer.hours')); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="contact-map" style="border-radius:18px;overflow:hidden;height:100%;min-height:480px;">
                        <iframe
                            src="https://www.google.com/maps?q=<?php echo e(urlencode(config('site.contact.map_query'))); ?>&output=embed"
                            width="100%" height="100%" style="border:0;min-height:480px;"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.final-cta', [
        'title' => __('about.final_cta.title'),
        'subtitle' => __('about.final_cta.subtitle'),
        'primary' => __('about.final_cta.primary'),
        'secondary' => __('about.final_cta.secondary'),
        'whatsappTopic' => 'a treatment plan',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', [
    'title' => __('about.meta_title'),
    'description' => __('about.meta_description'),
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/about.blade.php ENDPATH**/ ?>