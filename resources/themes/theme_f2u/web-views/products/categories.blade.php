@extends('layouts.front-end.app')

@section('title', translate('all_Categories'))

@push('css_or_js')
    <meta property="og:image" content="{{$web_config['web_logo']['path']}}"/>
    <meta property="og:title" content="Categories of {{$web_config['company_name']}} "/>
    <meta property="og:url" content="{{env('APP_URL')}}">
    <meta property="og:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">
    <meta property="twitter:card" content="{{$web_config['web_logo']['path']}}"/>
    <meta property="twitter:title" content="Categories of {{$web_config['company_name']}}"/>
    <meta property="twitter:url" content="{{env('APP_URL')}}">
    <meta property="twitter:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">

<style>
/*allcategories page*/
.categories-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 24px;
    padding: 40px 0;
}

.category-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 24px 16px;
    border-radius: 12px;
    transition: all 0.3s ease;
    text-decoration: none;
    min-height: 160px;
    position: relative;
}

/* Random pastel background colors with opacity */
.category-card:nth-child(4n+1) {
    background-color: rgba(255, 102, 102, 0.1); /* Light Red */
}
.category-card:nth-child(4n+2) {
    background-color: rgba(102, 178, 255, 0.1); /* Light Blue */
}
.category-card:nth-child(4n+3) {
    background-color: rgba(102, 255, 102, 0.1); /* Light Green */
}
.category-card:nth-child(4n+4) {
    background-color: rgba(255, 217, 102, 0.1); /* Light Yellow */
}

.category-icon {
    width: 48px;
    height: 48px;
    margin-bottom: 16px;
    transition: transform 0.3s ease;
    position: relative;
    z-index: 1;
}

.category-name {
    color: #2D2D2D;
    font-size: 15px;
    font-weight: 500;
    margin: 0;
    line-height: 1.4;
    transition: color 0.3s ease;
    position: relative;
    z-index: 1;
}

.category-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.08);
}

.category-card:hover .category-icon {
    transform: scale(1.1);
}

.category-card:hover .category-name {
    color: #006838;
}

@media (max-width: 1200px) {
    .categories-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 768px) {
    .categories-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        padding: 24px 0;
    }

    .category-card {
        padding: 16px 12px;
        min-height: 140px;
    }

    .category-icon {
        width: 40px;
        height: 40px;
        margin-bottom: 12px;
    }

    .category-name {
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endpush

@section('content')
    <div class="container rtl text-align-direction">
        <div class="categories-grid">
            @foreach($categories as $category)
                <a href="{{route('products', ['category_id'=> $category['id'],'data_from'=>'category','page'=>1])}}" 
                   class="category-card">
                    <img src="{{ getStorageImages(path: $category->icon_full_url, type: 'category') }}" 
                         alt="{{ $category['name'] }}" 
                         class="category-icon">
                    <h3 class="category-name" style="font-weight: 600">{{ $category['name'] }}</h3>
                </a>
            @endforeach
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/front-end/js/categories.js') }}"></script>
@endpush
