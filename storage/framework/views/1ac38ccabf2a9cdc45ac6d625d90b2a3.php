<?php $__env->startSection('content'); ?>

    <?php echo $__env->make('partials.page-header', [
        'title' => __('contact.hero_title'),
        'breadcrumb' => __('contact.breadcrumb'),
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="page-contact-us section-spacer">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-9">
                    <div class="section-title">
                        <h3 class="wow fadeInUp"><?php echo e(__('contact.intro.eyebrow')); ?></h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('contact.intro.title')); ?></h2>
                        <p class="wow fadeInUp lead-text" data-wow-delay="0.25s"><?php echo e(__('contact.intro.lead')); ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4" style="margin-bottom:60px;">
                <div class="col-lg-3 col-md-6">
                    <div class="contact-us-item wow fadeInUp">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-location-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('contact.cards.address_title')); ?></h3>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo e(urlencode(config('site.contact.map_query'))); ?>" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = config('site.contact.address_lines'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p><?php echo e($line); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-us-item wow fadeInUp" data-wow-delay="0.15s">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-phone-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('contact.cards.phone_title')); ?></h3>
                            <p><a href="tel:<?php echo e(config('site.contact.phone_e164')); ?>" style="color:inherit;"><?php echo e(config('site.contact.phone_display')); ?></a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-us-item wow fadeInUp" data-wow-delay="0.3s">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-phone-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('contact.cards.email_title')); ?></h3>
                            <p><a href="mailto:<?php echo e(config('site.contact.email')); ?>" style="color:inherit;"><?php echo e(config('site.contact.email')); ?></a></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="contact-us-item wow fadeInUp" data-wow-delay="0.45s">
                        <div class="icon-box"><img src="<?php echo e(asset('images/icon-watch-info.svg')); ?>" alt=""></div>
                        <div class="contact-info-content">
                            <h3><?php echo e(__('contact.cards.hours_title')); ?></h3>
                            <p><?php echo e(__('footer.hours')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row align-items-start g-4">
                <div class="col-lg-7">
                    <div class="section-title" style="margin-bottom:24px;">
                        <h2 class="text-anime-style-3" data-cursor="-opaque"><?php echo e(__('contact.form.title')); ?></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s"><?php echo e(__('contact.form.subtitle')); ?></p>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('contact_success')): ?>
                        <div class="form-success"><?php echo e(session('contact_success')); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('site.tracking.contact_conversion')): ?>
                        <!-- Google Ads conversion: contact form submit -->
                        <script>
                          if (typeof gtag === 'function') gtag('event', 'conversion', {'send_to': <?php echo json_encode(config('site.tracking.contact_conversion'), 15, 512) ?>});
                        </script>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('contact_error')): ?>
                        <div class="form-error-banner"><?php echo e(session('contact_error')); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <form method="POST" action="<?php echo e(lr('contact.submit')); ?>" class="contact-form" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="hp-field" aria-hidden="true">
                            <label>Website (leave empty)</label>
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="contact-name"><?php echo e(__('contact.form.name')); ?></label>
                                <input id="contact-name" name="name" type="text" class="form-control" value="<?php echo e(old('name')); ?>" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact-email"><?php echo e(__('contact.form.email')); ?></label>
                                <input id="contact-email" name="email" type="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact-phone"><?php echo e(__('contact.form.phone')); ?></label>
                                <input id="contact-phone" name="phone" type="tel" class="form-control" value="<?php echo e(old('phone')); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact-subject"><?php echo e(__('contact.form.subject')); ?></label>
                                <select id="contact-subject" name="subject" class="form-select" required>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = __('contact.form.subject_options'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>" <?php if(old('subject') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="contact-message"><?php echo e(__('contact.form.message')); ?></label>
                                <textarea id="contact-message" name="message" class="form-control" rows="6" required><?php echo e(old('message')); ?></textarea>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label class="form-check">
                                    <input type="checkbox" name="consent" value="1" <?php echo e(old('consent') ? 'checked' : ''); ?> required>
                                    <span><?php echo __('contact.form.consent'); ?></span>
                                </label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['consent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-default"><?php echo e(__('contact.form.submit')); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-5">
                    <div class="contact-map" style="border-radius:18px;overflow:hidden;height:100%;min-height:480px;">
                        <iframe
                            src="https://www.google.com/maps?q=<?php echo e(urlencode(config('site.contact.map_query'))); ?>&output=embed"
                            width="100%" height="100%" style="border:0;min-height:480px;"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', [
    'title' => __('contact.meta_title'),
    'description' => __('contact.meta_description'),
], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/contact.blade.php ENDPATH**/ ?>