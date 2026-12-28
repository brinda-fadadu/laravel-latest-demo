@extends('layouts.front-end.app')

@section('title',"Sign up to Farm to You")

@push('css_or_js')
    <link href="{{ theme_asset(path: 'assets/back-end/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ theme_asset(path: 'assets/back-end/css/croppie.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ theme_asset(path: 'assets/front-end/plugin/intl-tel-input/css/intlTelInput.css') }}">
@endpush


@section('content')


        <div class="py-5">
            <div class="first-el">
                <section>
                    <div class="container">
                        <div class="d-flex flex-column gap-2 align-items-center text-center">
                            <h2 class="section-title-style-2 mb-2 text-capitalize">👋 Nice to meet you today!</h2>
                            <p class="section-sub-title-style-2">Farm To You is a platform that connects consumers, producers, and retailers directly - for fresher food, stronger communities, and smarter sourcing.</p>

                        </div>


                        <div class="row justify-content-center registration-form-container border-radius-25 p-xs-1">
                            <div class="col-lg-6 col-md-6 pt-xs-2" >
                                <div class="text-center mx-2 border-radius-25 bg-white registration-form-panel mb-4 p-xs-3 start" id="registration-form-panel">
                                     <h6 class="font-size-20">
                                        We're adding producers and buyers every day.
                                    </h6>
                                    <br /><br /><br />
                                    <div class="row text-start">
                                        <div class='col-8'>
                                            <h6 class="font-size-20">
                                                Farm to Consumer
                                            </h6>
                                            <p class="font-size-20">
                                                Discover your food's Story
                                            </p>
                                        </div>
                                        <div class="col-3">
                                            <a class="btn btn--primary font-weight-400" href="/customer/auth/sign-up">
                                            Sign Up <i class="fal fa-chevron-double-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row text-start">
                                        <div class='col-8'>
                                            <h6 class="font-size-20">
                                                Farm to Producer
                                            </h6>
                                            <p class="font-size-20">
                                                Tools to grow your business.
                                            </p>
                                        </div>
                                        <div class="col-3">
                                            <a class="btn btn--primary font-weight-400" href="/vendor/auth/registration/index">
                                            Sign Up <i class="fal fa-chevron-double-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row text-start">
                                        <div class='col-8'>
                                            <h6 class="font-size-20">
                                                Farm to Retailer
                                            </h6>
                                            <p class="font-size-20">
                                                Source smarter. Support local.
                                            </p>
                                        </div>
                                        <div class="col-3">
                                            <a class="btn btn--primary font-weight-400" href="/customer/auth/sign-up/wholesale-buyer">
                                            Sign Up <i class="fal fa-chevron-double-right"></i>
                                            </a>
                                        </div>
                                    </div>


                                </div>

                            </div>
                            <div class="col-lg-6 col-md-6 ">

                                @include('web-views.customer-views.landing.partials.why-with-us')

                            </div>

                        </div>

                    </div>
                </section>


            </div>

        </div>


    <div class="modal fade registration-success-modal" tabindex="-1" aria-labelledby="toggle-modal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0 pb-0 d-flex justify-content-end">
                    <button type="button" class="btn-close border-0" data-dismiss="modal" aria-label="Close"><i
                           class="tio-clear"></i></button>
                </div>
                <div class="modal-body px-4 px-sm-5 pt-0">
                    <div class="d-flex flex-column align-items-center text-center gap-2 mb-2">
                        <img src="{{ theme_asset(path: 'assets/front-end/img/congratulations.png') }}" width="70"
                             class="mb-3 mb-20" alt="">
                        <h5 class="modal-title">{{ translate('congratulations_your_producer_account_is_all_set') }}</h5>
                        <div class="text-center">
                            {{ translate('start_managing_your_store') . ', ' . translate('adding_products') . ', ' . translate(' and_reaching_your_customers_today') }}.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css_or_js')



<style>
    .accordion .card-header button:focus {
        box-shadow: none;
    }

    .accordion .card-header button[aria-expanded="true"] i {
        transform: rotate(45deg);
    }

    .accordion .card-header button[aria-expanded="false"] i {
        transform: rotate(0deg);
    }

    .accordion .card-header:hover {
        background-color: #f8f9fa !important;
    }

</style>

@endpush

@push('script')
<script>
</script>
@endpush

@push('script')


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle accordion icon rotation
        const accordionButtons = document.querySelectorAll('#faqAccordion button[data-toggle="collapse"]');

        accordionButtons.forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('i');
                const isExpanded = this.getAttribute('aria-expanded') === 'true';

                // Toggle icon rotation
                if (isExpanded) {
                    icon.style.transform = 'rotate(0deg)';
                } else {
                    icon.style.transform = 'rotate(45deg)';
                }
            });
        });
    });
</script>

@endpush
