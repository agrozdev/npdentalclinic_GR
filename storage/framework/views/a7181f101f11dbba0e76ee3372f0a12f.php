<script src="<?php echo e(asset('js/jquery-3.7.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/validator.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.slicknav.js')); ?>"></script>
<script src="<?php echo e(asset('js/swiper-bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.waypoints.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.counterup.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.magnific-popup.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/SmoothScroll.js')); ?>"></script>
<script src="<?php echo e(asset('js/parallaxie.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.event.move.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.twentytwenty.js')); ?>"></script>
<script src="<?php echo e(asset('js/gsap.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/SplitText.js')); ?>"></script>
<script src="<?php echo e(asset('js/ScrollTrigger.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/jquery.mb.YTPlayer.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/wow.js')); ?>"></script>
<script src="<?php echo e(asset('js/function.js')); ?>"></script>

<script>
(function () {
    var KEY = 'npdc_cookie_consent';
    var banner = document.getElementById('cookie-banner');
    if (!banner) return;
    try {
        if (!localStorage.getItem(KEY)) {
            banner.classList.add('is-visible');
        }
    } catch (e) {
        banner.classList.add('is-visible');
    }
    banner.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-cookie-action]');
        if (!btn) return;
        try { localStorage.setItem(KEY, btn.dataset.cookieAction); } catch (err) {}
        banner.classList.remove('is-visible');
    });
})();
</script>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(config('site.tracking.whatsapp_conversion')): ?>
<!-- Google Ads: WhatsApp click conversion (every wa.me link sitewide) -->
<script>
document.addEventListener('click', function (e) {
  var link = e.target.closest('a[href*="wa.me"]');
  if (link && typeof gtag === 'function') {
    gtag('event', 'conversion', { 'send_to': <?php echo json_encode(config('site.tracking.whatsapp_conversion'), 15, 512) ?> });
  }
});
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/scripts.blade.php ENDPATH**/ ?>