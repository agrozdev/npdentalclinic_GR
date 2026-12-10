<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('partials.page-header', [
        'title' => __('aligners.hero.title'),
        'breadcrumb' => __('aligners.breadcrumb'),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php $__env->startPush('scripts'); ?>
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type' => 'MedicalWebPage',
        '@id' => url()->current() . '#webpage',
        'name' => __('aligners.hero.title'),
        'url' => url()->current(),
        'description' => __('aligners.meta_description'),
        'inLanguage' => 'en-GB',
        'isPartOf' => ['@id' => rtrim(url('/'), '/') . '/#website'],
        'about' => [
            '@type' => 'MedicalProcedure',
            'name' => 'Clear Aligner Orthodontic Treatment',
            'procedureType' => 'TherapeuticProcedure',
            'bodyLocation' => 'Teeth',
        ],
        'provider' => ['@id' => rtrim(url('/'), '/') . '/#organization'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

    </script>
    <script type="application/ld+json">
    <?php echo json_encode([
        '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => rtrim(url('/'), '/') . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => __('aligners.breadcrumb'), 'item' => url()->current()],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>

    </script>
    <?php $__env->stopPush(); ?>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('aligners.intro.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('aligners.intro.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('aligners.intro.lead')); ?></p>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.4s"><?php echo e(__('aligners.hero.subtitle')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <figure class="image-anime" style="border-radius:18px;overflow:hidden;">
                        <img src="<?php echo e(asset('images/dental-aligners.jpg')); ?>" alt="<?php echo e(__('aligners.hero.title')); ?>" style="width:100%;height:auto;">
                    </figure>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer" style="background:#f8fafc;">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('aligners.advantages.title')); ?></h2>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('aligners.advantages.points'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-6">
                        <div class="expertise-list-box wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                            <div class="expertise-list-title"><h3><?php echo e($point['title']); ?></h3></div>
                            <div class="expertise-list-content"><p><?php echo e($point['text']); ?></p></div>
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
                        <h3 class="wow fadeInUp"><?php echo e(__('aligners.process.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('aligners.process.title')); ?></h2>
                    </div>
                </div>
            </div>
            <div class="process-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('aligners.process.steps'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="process-step wow fadeInUp" data-wow-delay="<?php echo e(0.15 * $i); ?>s">
                        <span class="process-number"><?php echo e($step['number']); ?></span>
                        <h3><?php echo e($step['title']); ?></h3>
                        <p><?php echo e($step['text']); ?></p>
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
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('aligners.candidates.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('aligners.candidates.lead')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="quality-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('aligners.candidates.list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($item); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                    <p class="lead-text" style="margin-top:18px;font-size:15px;color:#6b7280;"><em><?php echo e(__('aligners.candidates.note')); ?></em></p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="section-spacer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('aligners.quality.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('aligners.quality.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('aligners.quality.lead')); ?></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="quality-list">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('aligners.quality.list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($item); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php echo $__env->make('partials.final-cta', [
        'title' => __('aligners.final_cta.title'),
        'subtitle' => __('aligners.final_cta.subtitle'),
        'primary' => __('aligners.final_cta.primary'),
        'secondary' => __('aligners.final_cta.secondary'),
        'whatsappTopic' => 'clear aligners',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', [
    'title' => __('aligners.meta_title'),
    'description' => __('aligners.meta_description'),
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/services/aligners.blade.php ENDPATH**/ ?>