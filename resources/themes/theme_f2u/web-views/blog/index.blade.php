@extends('layouts.front-end.app')

@section('title', 'Blogs')

@push('css_or_js')
<link href="{{ dynamicAsset(path: 'public/assets/select2/css/select2.min.css') }}" rel="stylesheet">
<style>
    .search-page-header{
        background: url("themes/theme_f2u/public/assets/front-end/img/blog/blog-header-bg.png") no-repeat center !important;
        background-size: cover !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #309953;
        border: #309953;
    }
    .arrow-icon {
        width: 1em;
        height: 1em;
        fill: #309953; /* default green */
        transition: fill 0.3s ease;
        vertical-align: middle;
    }
    .btn-outline-primary:hover .arrow-icon {
        fill: #ffffff; /* white on hover */
    }
    .search-title .form-control {
        padding-inline-end: 3rem;
    }
</style>
@endpush

@section('content')
<div class="container py-3" dir="{{Session::get('direction')}}">
    <div class="search-page-header">
        <div>
            <h5 class="font-semibold text-capitalize mb-0 text-start text-primary">
                {{ translate('Blogs') }}
            </h5>
        </div>
        <div class="d-flex flex-wrap gap-3">
            <div class="sorting-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                    <path d="M11.6667 7.80078L14.1667 5.30078L16.6667 7.80078" stroke="#D9D9D9" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"/>
                    <path
                        d="M7.91675 4.46875H4.58341C4.3533 4.46875 4.16675 4.6553 4.16675 4.88542V8.21875C4.16675 8.44887 4.3533 8.63542 4.58341 8.63542H7.91675C8.14687 8.63542 8.33341 8.44887 8.33341 8.21875V4.88542C8.33341 4.6553 8.14687 4.46875 7.91675 4.46875Z"
                        stroke="#D9D9D9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path
                        d="M7.91675 11.9688H4.58341C4.3533 11.9688 4.16675 12.1553 4.16675 12.3854V15.7188C4.16675 15.9489 4.3533 16.1354 4.58341 16.1354H7.91675C8.14687 16.1354 8.33341 15.9489 8.33341 15.7188V12.3854C8.33341 12.1553 8.14687 11.9688 7.91675 11.9688Z"
                        stroke="#D9D9D9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14.1667 5.30078V15.3008" stroke="#D9D9D9" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>
                <label class="for-sorting" for="sorting">
                    <span>{{translate('sort_by')}}</span>
                </label>
                <select class="filter-change" name="sort" id="sort">
                    <option value="desc">{{translate('Newest First')}}</option>
                    <option value="asc">{{translate('Oldest First')}} </option>
                </select>
            </div>
        </div>
        <div class="d-lg-none">
            <div class="filter-show-btn btn btn--primary py-1 px-2 m-0">
                <i class="tio-filter"></i>
            </div>
        </div>
    </div>
</div>
<div class="container pb-5 mb-2 mb-md-4 rtl __inline-35" dir="{{Session::get('direction')}}">
    <div class="row">
        <section class="col-lg-9">
            <div class="row">
                @if($blogs->total() > 0)
                    <div class="container">
                        @foreach($blogs as $blog)
                        <div class="row mb-4">
                            <!-- Blog Item -->
                            <div class="col-12">
                                <div class="d-flex align-items-start border rounded shadow-sm p-3">
                                    <!-- Image -->
                                    <div class="me-3" style="flex:0 0 200px;">
                                    <img src="{{ asset('storage/blog/'.$blog['image']) }}" alt="Blog image" class="img-fluid rounded" />
                                    </div>
                                    <!-- Content -->
                                    <div class="flex-grow-1">
                                        @foreach($blog->tags as $tag)
                                            <span class="badge bg-secondary mb-2">{{ $tag->name }}</span>
                                        @endforeach
                                    <h5 class="mb-2">
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-decoration-none text-dark">
                                            {{ Str::limit($blog->title, 88, '...') }}
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-3">
                                        {{ Str::limit(strip_tags($blog->description), 180, '...') }}
                                    </p>
                                    <div class="mb-3">
                                        @foreach($blog->categories as $cat)
                                            <span class="badge bg-primary text-white">{{ $cat->name }}</span>
                                        @endforeach
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="none" viewBox="0 0 24 24" style="vertical-align:middle;">
                                                <circle cx="10" cy="10" r="9" stroke="currentColor" stroke-width="2"></circle>
                                                <line x1="10" y1="10" x2="10" y2="4" stroke="currentColor" stroke-width="2"></line>
                                                <line x1="10" y1="10" x2="14" y2="10" stroke="currentColor" stroke-width="2"></line>
                                            </svg> {{ \Carbon\Carbon::parse($blog->updated_at)->format('d F Y') }}
                                        </small>
                                        <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-sm btn-outline-primary">
                                        Read more
                                        <svg class="arrow-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 1 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 1 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                                        </svg>
                                        </a>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="col-12">
                        <nav class="d-flex justify-content-between pt-2" aria-label="Page navigation"
                            id="paginator-ajax">
                            {!! $blogs->links() !!}
                        </nav>
                    </div>
                @else
                <div class="d-flex justify-content-center align-items-center w-100 py-5">
                    <div>
                        <img src="{{ theme_asset(path: 'assets/front-end/img/media/nodata.svg') }}" class="img-fluid" alt="">
                        <h6 class="text-muted">{{ translate('no_Blog_Found') }}</h6>
                    </div>
                </div>
                @endif
            </div>
        </section>
        <aside class="col-lg-3 hidden-xs col-md-3 col-sm-4 SearchParameters __search-sidebar {{Session::get('direction') === "rtl" ? 'pl-2' : 'pr-2'}}"
            id="SearchParameters">
            <div class="cz-sidebar __inline-35 p-4 overflow-hidden" id="shop-sidebar">
                <div class="cz-sidebar-header p-0">
                    <button class="close ms-auto fs-18-mobile"
                            type="button" data-dismiss="sidebar" aria-label="Close">
                        <i class="tio-clear"></i>
                    </button>
                </div>
                <div class="pb-0 shop-sidebar-scroll">
                    <div class="d-flex gap-3 flex-column">
                        <div class="search-title rtl">
                            <h6 class="font-semibold fs-15 mb-2">{{ translate('Search') }}</h6>
                            <div class="position-relative d-flex align-items-center">
                                <input type="input" class="form-control" id="title" name="title" value="" placeholder="{{translate('Search')}}">
                                <span class="position-absolute inset-inline-end-10px cursor-pointer"  id="title-search" data-placement="top" title="{{ translate('Search') }}">
                                    <img width="16" src="{{theme_asset('assets/img/svg_icon/search-normal.svg')}}" class="dark-support" alt="">
                                </span>
                            </div>
                        </div>
                        <div>
                            <h6 class="font-semibold fs-15 mb-2">{{ translate('Category') }}</h6>
                                <select id="category" class="form-control custom-select filter-on-product-type-change" name="category">
                                    <option value="">{{translate('Select_Category')}}</option>
                                    @foreach($categories['data'] as $cat)
                                        <option value="{{$cat['slug']}}">{{$cat['name']}}</option>
                                    @endforeach
                                </select>
                        </div>
                        <div>
                            <h6 class="font-semibold fs-15 mb-2">{{ translate('Tag') }}</h6>
                            <select class="form-control custom-select" name="tag[]" multiple id="tagSelect">
                                <option value="">{{translate('Select_Tag')}}</option>
                                @foreach($tags['data'] as $tag)
                                    <option value="{{$tag['name']}}">{{$tag['name']}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary w-100" id="clear_search">Clear Search</button>
                        </div>
                    </div>
                </div>

            </div>
            <div class="sidebar-overlay"></div>
        </aside>
    </div>
</div>
@endsection
@push('script')
<script src="{{ dynamicAsset('public/assets/select2/js/select2.min.js') }}"></script>
<script src="{{ theme_asset(path: 'assets/front-end/js/blog.js') }}"></script>
@endpush
