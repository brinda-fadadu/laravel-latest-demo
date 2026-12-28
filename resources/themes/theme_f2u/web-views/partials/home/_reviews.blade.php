<footer class="page-footer font-small bg-green-200">
    <div class="our-review-section py-5 px-5 bg-green-200">
        <div class="container">
            @php
                $reviews = collect([]);
                $sectionTitle = 'Our Reviews Spotlight';
                $sectionDescription = '';

                if (isset($reviewsSpotlightData) && is_array($reviewsSpotlightData)) {
                    $reviews = $reviewsSpotlightData['reviews'] ?? collect([]);
                    $sectionTitle = $reviewsSpotlightData['section_title'] ?? 'Our Reviews Spotlight';
                    $sectionDescription = $reviewsSpotlightData['section_description'] ?? '';
                }

                // Ensure $reviews is a collection
                if (!($reviews instanceof \Illuminate\Support\Collection)) {
                    $reviews = collect($reviews ?? []);
                }

                $showNavigation = $reviews->count() > 3;
            @endphp

            <div class="section-header d-flex justify-content-between align-items-center mb-4 mt-4">
                <div>
                    <h2 class="section-title mb-0">{{ $sectionTitle }}</h2>
                    @if(!empty($sectionDescription))
                        <p class="text-muted mb-0 mt-2">{{ $sectionDescription }}</p>
                    @endif
                </div>
                @if($showNavigation)
                    <div class="review-navigation">
                        <button class="nav-btn prev btn btn-outline-primary" id="reviewPrev">
                            <i class="fal fa-chevron-double-left text-white"></i>
                        </button>
                        <button class="nav-btn next btn btn-outline-primary" id="reviewNext">
                            <i class="fal fa-chevron-double-right text-white"></i>
                        </button>
                    </div>
                @endif
            </div>

            <div class="reviews-slider">
                @if($reviews->count() > 0)
                    @foreach($reviews as $review)
                        @if($review->customer && $review->product)
                        <div class="review-card">
                            <div class="reviewer-info d-flex align-items-center">
                                <img src="{{ getStorageImages(path: $review->customer->image_full_url ?? '', type: 'profile') }}"
                                     alt="reviewer"
                                     class="reviewer-image">
                                <div class="reviewer-details ms-3 pt-3 px-3">
                                    <h5 class="reviewer-name mb-0">{{ $review->customer->f_name ?? '' }} {{ $review->customer->l_name ?? '' }}</h5>
                                    <div class="rating">
                                    <span class="rating-text ms-1">{{ number_format($review->rating, 1) }} <i class="fa fa-star filled"></i> Rating</span>
                                    </div>
                                </div>
                            </div>
                            <p class="review-text mb-3">{{ Str::limit($review->comment ?? '', 150) }}</p>
                            <div class="product-info d-flex align-items-center">
                                @if($review->product && $review->product->slug)
                                    <a href="{{ route('product', $review->product->slug) }}" class="d-flex align-items-center text-decoration-none">
                                        <img src="{{ asset('storage/product/thumbnail/' . ($review->product->thumbnail ?? '')) }}"
                                             alt="product"
                                             class="product-image">
                                        <span class="product-name ms-2">{{ $review->product->name ?? '' }}</span>
                                    </a>
                                @else
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/product/thumbnail/' . ($review->product->thumbnail ?? '')) }}"
                                             alt="product"
                                             class="product-image">
                                        <span class="product-name ms-2">{{ $review->product->name ?? '' }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <p class="text-muted">{{ translate('No reviews available at the moment.') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .our-review-section {
            background-color:rgb(246 255 239);
        }

        .section-title {
            color: #1B1C1E;
            font-size: 24px;
            font-weight: 600;
        }

        .nav-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #64748B;
        }

        .nav-btn:hover {
            background: #F1F5F9;
            color: #1B1C1E;
        }

        .nav-btn.prev {
            margin-right: 8px;
            padding: 16px 17px;
            background-color: #309953 !important;
        }

        .reviews-slider {
            display: flex;
            gap: 24px;
            overflow-x: hidden;
            scroll-behavior: smooth;
            padding: 20px;
            margin-top: 10px;
            width: 100%;
            /* background:rgba(218, 233, 148, 0.43); */
        }

        .review-card {
            min-width: 380px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding-top: 12px;
            padding-bottom: 20px;
            padding-left: 20px;
            padding-right: 16px;
            transition: all 0.3s ease;
        }

        .review-card:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }

        .reviewer-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }

        .reviewer-name {
            color: #1B1C1E;
            font-size: 17px;
            font-weight: 400;
        }

        .rating {
            color: #64748B;
            font-size: 14px;
            font-weight: 400;
        }

        .rating .fa-star.filled {
            color: #F59E0B;
        }

        .rating-text {
            color: #64748B;
        }

        .review-text {
            color: #475569;
            font-size: 14px;
            line-height: 1.6;

            padding-bottom: 0px;
            border-bottom: 1px solid #e0e0e0;
            margin-right: 10px;
            font-weight: 500;
            font-size: 15px;
            height: 80px;
            overflow: hidden;
        }

        .product-image {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
        }

        #reviewPrev {
            padding: 16px 17px;
        }
        #reviewNext:hover {
            background-color: #5A2FF9 !important;
        }

        .product-name {
            color: #64748B;
            font-size: 14px;
            font-weight: 500;
        }

        .product-info a {
            color: inherit;
            transition: opacity 0.2s ease;
        }

        .product-info a:hover {
            opacity: 0.8;
        }

        .product-info a:hover .product-name {
            color: #309953;
        }

        @media (max-width: 768px) {
            .review-card {
                min-width: 300px;
            }
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const slider = document.querySelector('.reviews-slider');
        const prevBtn = document.getElementById('reviewPrev');
        const nextBtn = document.getElementById('reviewNext');

        // Only initialize navigation if buttons exist (reviews count > 3)
        if (prevBtn && nextBtn && slider) {
            const cardWidth = 404; // card width + gap

            prevBtn.addEventListener('click', () => {
                slider.scrollLeft -= cardWidth;
            });

            nextBtn.addEventListener('click', () => {
                slider.scrollLeft += cardWidth;
            });
        }
    });
    </script>
</footer>
