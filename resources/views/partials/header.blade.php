@php
    // Route name without the 'en.' prefix, so active states work in both languages.
    $current = preg_replace('/^en\./', '', (string) request()->route()?->getName());
    $hasBlog = \App\Support\BlogRepository::hasPosts();
@endphp
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ lr('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('site.brand') }}" style="max-height:48px;width:auto;">
                </a>

                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item">
                                <a class="nav-link {{ $current === 'home' ? 'active' : '' }}" href="{{ lr('home') }}">{{ __('nav.home') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $current === 'about' ? 'active' : '' }}" href="{{ lr('about') }}">{{ __('nav.about') }}</a>
                            </li>
                            <li class="nav-item submenu">
                                <a class="nav-link {{ str_starts_with((string) $current, 'services.') ? 'active' : '' }}" href="#">{{ __('nav.services') }}</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ lr('services.implants') }}">{{ __('nav.implants') }}</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ lr('services.aligners') }}">{{ __('nav.aligners') }}</a></li>
                                </ul>
                            </li>
@if ($hasBlog)
                            <li class="nav-item">
                                <a class="nav-link {{ str_starts_with((string) $current, 'blog.') ? 'active' : '' }}" href="{{ lr('blog.index') }}">{{ __('nav.blog') }}</a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link {{ $current === 'contact' ? 'active' : '' }}" href="{{ lr('contact') }}">{{ __('nav.contact') }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="contact-now-box d-inline-flex">
                        <div class="icon-box">
                            <img src="{{ asset('images/icon-phone-header.svg') }}" alt="">
                        </div>
                        <div class="contact-now-box-content">
                            <p>{{ __('nav.need_help') }}</p>
                            <h3><a href="tel:{{ config('site.contact.phone_e164') }}" style="color:inherit;text-decoration:none;">{{ config('site.contact.phone_display') }}</a></h3>
                        </div>
                    </div>
                </div>

                {{-- Language switcher: links straight to the same page in the other language. --}}
                <div class="language-switcher d-flex align-items-center" style="margin-left:12px;gap:6px;white-space:nowrap;">
                    @foreach (config('site.locales') as $code => $label)
                        @php $altUrl = localized_url(request()->route(), $code); @endphp
                        @if (app()->getLocale() === $code)
                            <span style="font-weight:700;font-size:13px;text-transform:uppercase;color:#b8943a;">{{ $code === 'el' ? 'ΕΛ' : 'EN' }}</span>
                        @else
                            <a href="{{ $altUrl ?? ($code === 'en' ? route('en.home') : route('home')) }}" hreflang="{{ $code }}" lang="{{ $code }}"
                               style="font-size:13px;text-transform:uppercase;color:#555;text-decoration:none;"
                               title="{{ $label }}">{{ $code === 'el' ? 'ΕΛ' : 'EN' }}</a>
                        @endif
                        @if (! $loop->last)<span style="color:#ccc;">|</span>@endif
                    @endforeach
                </div>

                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
