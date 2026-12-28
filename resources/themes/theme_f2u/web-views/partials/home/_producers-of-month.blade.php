<section class="container-fluid producers-of-month pb-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-4 d-flex flex-column align-items-center mt-3">
                <div class="left-producers-of-month w-100">
                    @php
                        $sectionLabel = 'Top Producers';
                        $sectionTitle = 'Follow Favorite Farms';
                        $sectionContent = '';
                        $buttonText = 'Start Following';
                        $buttonLink = '/posts';
                        
                        if (isset($topProducersData) && is_array($topProducersData)) {
                            $sectionLabel = $topProducersData['section_label'] ?? 'Top Producers';
                            $sectionTitle = $topProducersData['section_title'] ?? 'Follow Favorite Farms';
                            $sectionContent = $topProducersData['section_content'] ?? '';
                            $buttonText = $topProducersData['button_text'] ?? 'Start Following';
                            $buttonLink = $topProducersData['button_link'] ?? '/posts';
                        }
                    @endphp
                    @if(!empty($sectionLabel))
                        <h6>{{ $sectionLabel }}</h6>
                    @endif
                    @if(!empty($sectionTitle))
                        <h2 class="font-weight-bold">{{ $sectionTitle }}</h2>
                    @endif
                    @if(!empty($sectionContent))
                        <p class="text-muted">{{ $sectionContent }}</p>
                    @endif
                    @if(!empty($buttonText))
                        <button id="producerofmonth" class="btn-secondary" data-link="{{ $buttonLink }}">{{ $buttonText }}</button>
                    @endif
                </div>
            </div>
            <div class="col-12 col-md-8">
                <div class="carousel-wrap p-1">
                    <div class="owl-carousel owl-theme" id="producers_of_month">
                        @foreach($topVendorsList as $index => $topVendor)
                            <a href="{{ route('shopView', ['id' => $topVendor['slug']]) }}">
                            <div class="item">
                                <div class="custom-card">
                                    <div class="image-container">
                                        <img src="{{ asset('storage/shop/banner/') .'/'. $topVendor->banner }}" class="card-img-top"
                                            alt="{{ $topVendor->name }}">
                                        <span
                                            class="favorite-icon"
                                            data-auth="{{ auth('customer')->check() }}"
                                            data-seller_id="{{ $topVendor->id }}"
                                        >
                                            <img id="follow_img"
                                                src= {{ theme_asset(path: $topVendor->follower ? "assets/img/svg_icon/Favorite-filled.svg" :
                                                "assets/img/svg_icon/Favorite.svg")}}
                                            />
                                        </span>
                                    </div>
                                    <div class="card-body d-flex align-items-center">
                                        <!-- Image Section -->
                                        <div class="bottom-icon mr-2">
                                            <img src="{{ asset('storage/shop/') .'/'. $topVendor->image }}" alt="Category Icon"
                                                class="category-icon" style="margin-top: 15px;">
                                        </div>
                                        <!-- Text Section -->
                                        <div class="text-left">
                                            <h5 class="card-title mb-0">{{ $topVendor->name }}</h5>
                                            <p class="mb-0 text-muted">{{ $topVendor->rating }} <i class="tio-star text-warning"></i> Rating</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('script')
    <script>
        $("button#producerofmonth").click(function(){
            const link = $(this).data('link') || '/posts';
            location.href = link;
        });
    </script>
@endpush
