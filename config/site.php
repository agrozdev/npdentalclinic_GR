<?php

return [
    'brand' => 'NP Dental Clinic',
    // Default tagline (Greek). Translated per page via lang/*/home.php meta tags.
    'tagline' => 'Οδοντικά εμφυτεύματα & διάφανοι νάρθηκες στη Σόφια για ασθενείς από την Ελλάδα',

    // Production domain (used by robots.txt / sitemap when APP_URL is local).
    'domain' => 'https://www.npdentalclinic.gr',

    'contact' => [
        'phone_display' => '+359 89 865 2858',
        'phone_e164' => '+359898652858',
        'whatsapp_e164' => '359887570020',
        'whatsapp_display' => '+359 88 757 0020',
        'whatsapp_phone_e164' => '+359887570020',
        'email' => 'info@npdentalclinic.com',
        // Recipients for contact-form enquiries (not shown publicly).
        'form_recipients' => [
            'info@npdentalclinic.com',
            'atanasgrozdev@yahoo.com',
        ],
        'hours' => 'Mon–Sun 8:00–20:00',
        'address_lines' => [
            'ul. Akademik Yordan Trifonov 5',
            '1700 Sofia, Bulgaria',
        ],
        'address_inline' => 'ul. Akademik Yordan Trifonov 5, 1700 Sofia, Bulgaria',
        'map_query' => 'NP Dental Clinic, ul. Akademik Yordan Trifonov 5, Sofia, Bulgaria',
    ],

    'social' => [
        'facebook' => '#',
        'instagram' => '#',
        'linkedin' => '#',
    ],

    // Greek is the default locale and lives at bare URLs ("/about");
    // English lives under a real /en prefix ("/en/about") - see routes/web.php.
    'locales' => [
        'el' => 'Ελληνικά',
        'en' => 'English',
    ],

    'default_locale' => 'el',
    'fallback_locale' => 'el',

    // Tracking IDs for npdentalclinic.gr - left empty on purpose so the
    // .co.uk GA4 / Google Ads / Search Console IDs never leak onto this site.
    'tracking' => [
        'ga4' => env('GA4_ID'),
        'google_ads' => env('GOOGLE_ADS_ID'),
        'gsc_verification' => env('GSC_VERIFICATION'),
        // Full send_to value, e.g. AW-XXXXXXXXX/abcDEF123
        'contact_conversion' => env('GOOGLE_ADS_CONTACT_CONVERSION'),
        'whatsapp_conversion' => env('GOOGLE_ADS_WHATSAPP_CONVERSION'),
    ],
];
