<section class="container rtl pt-4">
    <div class="spotlight-section pt-xs-4">
        <div class="row">
            <div class="col-md-6 text-content">
                <p class="spotlight-label">{{ $settings['section_label'] ?? '' }}</p>
                <h2 class="spotlight-title">{{ $settings['main_title'] ?? '' }}</h2>
                <p class="spotlight-description">
                    {{ $settings['content_text'] ?? '' }}
                </p>
                <button id="spotlight" class="btn-secondary">{{ $settings['button_text'] ?? '' }}</button>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                <div class="spotlight-card">
                    <img src="{{ $settings['main_image'] ?? '' }}" alt="Producer Spotlight" class="main-image">
                    <div style="" class="logo-box">
                        <img src="{{ theme_asset(path: 'images/test/frame-spotlight.png') }}" alt="Producer Spotlight Logo"
                            class="logo">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@push('script')
    <script>
        $("button#spotlight").click(function(){
            location.href='{{ $settings["button_link"] ?? "#" }}';
        });
    </script>
@endpush

