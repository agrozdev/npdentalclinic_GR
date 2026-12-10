@extends('layouts.app', [
    'title' => __('legal.terms.meta_title'),
    'description' => __('legal.terms.meta_description'),
])

@section('content')

    @include('partials.page-header', [
        'title' => __('legal.terms.title'),
        'breadcrumb' => __('legal.terms.breadcrumb'),
    ])

    <section class="legal-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <p class="legal-meta">{{ __('legal.last_updated', ['date' => __('legal.updated_date')]) }}</p>

                    @include('legal.body.'.app()->getLocale().'.terms')
                </div>
            </div>
        </div>
    </section>

@endsection
