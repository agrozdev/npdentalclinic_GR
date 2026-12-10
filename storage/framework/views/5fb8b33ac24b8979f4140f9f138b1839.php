<?php
    $brand = config('site.brand');
    // Don't append the brand twice when the page title already contains it.
    $titleText = isset($title) ? (str_contains($title, $brand) ? $title : $title.' | '.$brand) : $brand.' — '.__('home.meta_description');
    $descText = $description ?? __('home.meta_description');
    $ogImage = isset($ogImage) ? asset($ogImage) : asset('images/npdental-hero-image.jpg');
?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php
    $tracking = config('site.tracking');
    $route = request()->route();
    $elUrl = localized_url($route, 'el');
    $enUrl = localized_url($route, 'en');
    $canonical = (app()->getLocale() === 'en' ? $enUrl : $elUrl) ?? url()->current();
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($tracking['ga4'])): ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($tracking['ga4']); ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '<?php echo e($tracking['ga4']); ?>');
  <?php if(! empty($tracking['google_ads'])): ?>
  gtag('config', '<?php echo e($tracking['google_ads']); ?>');
  <?php endif; ?>
</script>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta name="description" content="<?php echo e($descText); ?>">
<meta name="author" content="<?php echo e($brand); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! empty($tracking['gsc_verification'])): ?>
<meta name="google-site-verification" content="<?php echo e($tracking['gsc_verification']); ?>" />
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<link rel="canonical" href="<?php echo e($canonical); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($elUrl): ?>
<link rel="alternate" hreflang="el" href="<?php echo e($elUrl); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($enUrl): ?>
<link rel="alternate" hreflang="en" href="<?php echo e($enUrl); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($elUrl): ?>
<link rel="alternate" hreflang="x-default" href="<?php echo e($elUrl); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo e($titleText); ?>">
<meta property="og:description" content="<?php echo e($descText); ?>">
<meta property="og:url" content="<?php echo e($canonical); ?>">
<meta property="og:locale" content="<?php echo e(app()->getLocale() === 'en' ? 'en_GB' : 'el_GR'); ?>">
<meta property="og:site_name" content="<?php echo e($brand); ?>">
<meta property="og:image" content="<?php echo e($ogImage); ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo e($titleText); ?>">
<meta name="twitter:description" content="<?php echo e($descText); ?>">
<meta name="twitter:image" content="<?php echo e($ogImage); ?>">

<title><?php echo e($titleText); ?></title>

<link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
<link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

<link href="<?php echo e(asset('css/bootstrap.min.css')); ?>" rel="stylesheet" media="screen">
<link href="<?php echo e(asset('css/slicknav.min.css')); ?>" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/swiper-bundle.min.css')); ?>">
<link href="<?php echo e(asset('css/all.css')); ?>" rel="stylesheet" media="screen">
<link href="<?php echo e(asset('css/animate.css')); ?>" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/magnific-popup.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/twentytwenty.css')); ?>">
<link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet" media="screen">
<link href="<?php echo e(asset('css/dental-site.css')); ?>" rel="stylesheet" media="screen">

<?php echo $__env->make('partials.schema', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php /**PATH /var/www/html/npdentalclinic_GR/resources/views/partials/head.blade.php ENDPATH**/ ?>