@php
    $sectionConfig = isset($section) && $section->config ? json_decode($section->config, true) : [];
    $spotLightDeals = [
        'section_label' => $sectionConfig['section_label'] ?? '',
        'main_title' => (isset($section) && $section->section_name) ? $section->section_name : ($sectionConfig['main_title'] ?? 'Producer Spotlight'),
        'content_text' => (isset($section) && $section->description) ? $section->description : ($sectionConfig['content_text'] ?? ''),
        'button_text' => $sectionConfig['button_text'] ?? 'Shop Now',
        'button_link' => $sectionConfig['button_link'] ?? route('products', ['data_from' => 'all', 'page' => 1]),
        'main_image' => !empty($sectionConfig['main_image']) ? dynamicStorage('storage/app/public/homepage/' . $sectionConfig['main_image']) : theme_asset('assets/front-end/img/spotlight_deals.webp'),
    ];
    $sectionId = isset($section) ? $section->id : 'default';
@endphp
@if(!empty($spotLightDeals['main_title']))
<section class="spotlight-section-wrapper">
    <div class="container rtl pt-4">
        <div class="spotlight-section pt-xs-4">
            <div class="row">
                <div class="col-md-6 text-content">
                    @if(!empty($spotLightDeals['section_label']))
                        <p class="spotlight-label">{{ $spotLightDeals['section_label'] }}</p>
                    @endif
                    <h2 class="spotlight-title">{{ $spotLightDeals['main_title'] ?? 'Producer Spotlight' }}</h2>
                    @if(!empty($spotLightDeals['content_text']))
                        <p class="spotlight-description">
                            {{$spotLightDeals['content_text']}}
                        </p>
                    @endif
                    @if(!empty($spotLightDeals['button_text']))
                        <button type="button" id="spotlight-{{ $sectionId }}" class="btn-secondary spotlight-btn" data-link="{{ $spotLightDeals['button_link'] }}">{{ $spotLightDeals['button_text'] }}</button>
                    @endif
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                        <div class="spotlight-card">
                            <img src="{{ $spotLightDeals['main_image'] ?? theme_asset('assets/front-end/img/spotlight_deals.webp') }}" alt="Producer Spotlight" class="main-image">
                                <div style="" class="logo-box">
                                    <img src="{{ theme_asset(path: 'images/test/frame-spotlight.png') }}" alt="Producer Spotlight Logo"
                                        class="logo">
                                </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</section>
@once
@push('script')
    <script>
        $(document).on('click', 'button.spotlight-btn', function(){
            var link = $(this).data('link');
            if (link) location.href = link;
        });
    </script>
@endpush
@endonce
@endif
