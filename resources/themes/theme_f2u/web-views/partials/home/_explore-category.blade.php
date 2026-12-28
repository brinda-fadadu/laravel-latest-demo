@push('script')
<script>
    $( document ).ready(function() {
        $("#explore .view-all-btn").click(function(){
            location.href='/categories';
        });
    });
</script>
@endpush
@push('css_or_js')
<style>
    #explore .main {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 40px 0;
    }

    #explore .design-image img {
        width: 100%;
        max-width: 450px;
        border-radius: 10px;
        min-height: 400px;
        display: block;
        mask: url(/themes/theme_f2u/public/assets/img/svg_icon/explore-mask.svg);
        mask-size: cover;
    }

    #explore .image_responsive {
        display: none;
    }

    #explore .content {
        flex: 1;
    }

    #explore .inner {
        display: flex;
        align-items: flex-start;
        padding-left: 20px;
        margin-bottom: 50px;
    }

    #explore .title-wrapper {
        display: flex;
        align-items: baseline;
        gap: 20px;
        flex-wrap: wrap;
    }

    #explore .title {
        max-width: 500px;
        width: 100%;
        font-size: 85px;
        font-weight: bold;
        color: #B3BBB9;
        -webkit-text-stroke: 2px #B3BBB9;
        margin: 0;
        line-height: 1.1;
    }

    #explore .view-all-btn {
        cursor: pointer;
        position: relative;
    }

    #explore .carousel-inner {
        position: relative;
        z-index: 10;
        padding-right: 25px;
        padding-top: 10px;
    }

    #explore #categoryCarousel {
        left: -80px;
    }

    .category-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px 16px;
        border-radius: 12px;
        transition: all 0.5s ease;
        text-decoration: none;
        min-height: 150px;
        position: relative;
        margin-left: 20px;
        width: 100%;
        max-width: 300px;
    }

    .category-card img {
        width: 48px;
        height: 48px;
        margin-bottom: 16px;
        transition: transform 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .carousel-item .row .col-md-3:nth-of-type(1) .category-card { background-color: #FFF3EB; }
    .carousel-item .row .col-md-3:nth-of-type(2) .category-card { background-color: #FFFCEB; }
    .carousel-item .row .col-md-3:nth-of-type(3) .category-card { background-color: #FEEFEA; }
    .carousel-item .row .col-md-3:nth-child(4) .category-card { background-color: #F2FCE4; }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(85, 86, 85, 0.8);
    }

    .category-card:hover .category-icon {
        transform: scale(1.0);
    }

    .explore-img {
        border-radius: 10px;
    }

    @media (max-width: 953px) and (min-width: 769px) {
        .announcement span, p {
            font-size: 10px;
        }
        #explore .title {
            font-size: 34px !important;
        }
    }
    /* RESPONSIVE STYLES */
    @media (max-width: 952px) {

        #explore #categoryCarousel {
            min-height: auto;
        }

        #explore .main {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 20px 0;
        }

        #explore .design-image {
            display: none !important;
        }

        #explore .image_responsive {
            display: block;
            width: 100%;
            max-width: 450px;
            margin: 20px auto;
        }

        #explore .content {
            width: 100%;
        }

        #explore .inner {
            flex-direction: column;
            align-items: center;
            padding: 0;
            margin-bottom: 0px;
            width: 100%;
        }

        #explore .title-wrapper {
            justify-content: center;
        }

        #explore .title {
            font-size: 36px;
            -webkit-text-stroke: 1px #B3BBB9;
            margin: 0 auto 15px;
            text-align: center;
        }

        #explore #categoryCarousel {
            left: 0;
            padding: 0 10px;
        }

        #explore .carousel-inner {
            padding-right: 0;
        }

        .category-card {
            margin: 10px auto;
        }
    }
</style>
@endpush

<section id="explore" class="pt-3">
    <div class="container">
        <div class="main">
            <div class="design-image d-none d-md-block">
                @php
                    $image = $config['image'] ?? theme_asset(path: 'assets/front-end/img/explore_cat.webp');
                    if(isset($config['image']) && !empty($config['image'])) {
                        $image = dynamicStorage('storage/app/public/explore-categories/' . $config['image']);
                    }
                @endphp
                <img src="{{ $image }}" alt="Shopping">
            </div>
            <div class="content">
                <div class="inner">
                    <div class="title-wrapper">
                        <h2 class="title">{{ $config['main_text'] ?? 'Explore Categories' }}</h2>
                        <a href="/categories" class="btn btn-outline-primary view-all-btn">{{ $config['button_text'] ?? translate('view_all') }} <i class="fal fa-chevron-double-right"></i></a>
                    </div>
                </div>
                <div class="image_responsive mt-xs-0">
                    <img class="explore-img" src="{{ $image }}" alt="Shopping">
                </div>
                <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner">
                        @php
                            $categorySet1 = $config['category_set_1'] ?? [];
                            $categorySet2 = $config['category_set_2'] ?? [];
                            $showDefaultCategories = $config['show_default_categories'] ?? true;

                            // If category_set_1 contains IDs, fetch category objects
                            if(!empty($categorySet1) && is_array($categorySet1) && is_numeric($categorySet1[0] ?? null)) {
                                $categoriesById = \App\Models\Category::whereIn('id', $categorySet1)
                                    ->with(['product' => function ($query) {
                                        return $query->active()->withCount(['orderDetails']);
                                    }])
                                    ->get()
                                    ->keyBy('id');
                                // Preserve the order from admin selection
                                $categorySet1 = collect($categorySet1)->map(function($id) use ($categoriesById) {
                                    return $categoriesById[$id] ?? null;
                                })->filter()->values();
                            } elseif(empty($categorySet1) && $showDefaultCategories) {
                                $categorySet1 = \App\Utils\CategoryManager::getCategoriesWithCountingAndPriorityWiseSorting(dataLimit: 4);
                            }

                            // If category_set_2 contains IDs, fetch category objects
                            if(!empty($categorySet2) && is_array($categorySet2) && is_numeric($categorySet2[0] ?? null)) {
                                $categoriesById = \App\Models\Category::whereIn('id', $categorySet2)
                                    ->with(['product' => function ($query) {
                                        return $query->active()->withCount(['orderDetails']);
                                    }])
                                    ->get()
                                    ->keyBy('id');
                                // Preserve the order from admin selection
                                $categorySet2 = collect($categorySet2)->map(function($id) use ($categoriesById) {
                                    return $categoriesById[$id] ?? null;
                                })->filter()->values();
                            } elseif(empty($categorySet2) && $showDefaultCategories) {
                                $categorySet2 = \App\Utils\CategoryManager::getCategoriesWithCountingAndPriorityWiseSorting(dataLimit: 3);
                            }
                        @endphp

                        <!-- Slide 1 -->
                        @if(!empty($categorySet1))
                        <div class="carousel-item active">
                            <div class="row">
                                @foreach($categorySet1 as $category)
                                    @php($cat = is_array($category) ? (object)$category : $category)
                                    <div class="col-md-3">
                                        <div class="category-card">
                                            <a href="{{ route('products', ['category_id'=> $cat->id ?? $cat['id'], 'data_from'=>'category', 'page'=>1]) }}">
                                                <img src="{{ getStorageImages(path: $cat->icon_full_url ?? $cat['icon_full_url'] ?? '', type: 'category') }}"
                                                     alt="{{ $cat->name ?? $cat['name'] ?? '' }}"
                                                     class="category-icon">
                                                <p>{{ $cat->name ?? $cat['name'] ?? '' }}</p>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Slide 2 -->
                        @if(!empty($categorySet2))
                        <div class="carousel-item">
                            <div class="row">
                                @foreach($categorySet2 as $category)
                                    @php($cat = is_array($category) ? (object)$category : $category)
                                    <div class="col-md-3">
                                        <div class="category-card">
                                            <a href="{{ route('products', ['category_id'=> $cat->id ?? $cat['id'], 'data_from'=>'category', 'page'=>1]) }}">
                                                <img src="{{ getStorageImages(path: $cat->icon_full_url ?? $cat['icon_full_url'] ?? '', type: 'category') }}"
                                                     alt="{{ $cat->name ?? $cat['name'] ?? '' }}"
                                                     class="category-icon">
                                                <p>{{ $cat->name ?? $cat['name'] ?? '' }}</p>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif


                    </div>
                </div> <!-- carousel -->
            </div>
        </div>
    </div>
</section>
