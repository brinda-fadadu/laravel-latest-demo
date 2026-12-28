@extends('layouts.front-end.app')

@section('title', (request('filter') && request('filter') == 'top-vendors' ? translate('top_Stores') : translate('all_Stores')))

@push('css_or_js')
    <meta property="og:image" content="{{$web_config['web_logo']['path']}}"/>
    <meta property="og:title" content="Brands of {{$web_config['company_name']}} "/>
    <meta property="og:url" content="{{env('APP_URL')}}">
    <meta property="og:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">
    <meta property="twitter:card" content="{{$web_config['web_logo']['path']}}"/>
    <meta property="twitter:title" content="Brands of {{$web_config['company_name']}}"/>
    <meta property="twitter:url" content="{{env('APP_URL')}}">
    <meta property="twitter:description" content="{{ substr(strip_tags(str_replace('&nbsp;', ' ', $web_config['about']->value)),0,160) }}">

        <style>/* Set the size of the div element that contains the map */
            #map {
                height: 400px; /* The height is 400 pixels */
                width: 100%; /* The width is the width of the web page */
            }
            </style>
@endpush

@section('content')

    <div class="container mb-md-4 {{Session::get('direction') === "rtl" ? 'rtl' : ''}} __inline-65">
        <div class="bg-primary-light rounded-10 my-4 p-3 p-sm-4" data-bg-img="{{ theme_asset(path: 'public/assets/front-end/img/media/bg.png') }}">
            <div class="row g-2 align-items-center">
                <div class="col-lg-8 col-md-6">
                    <div class="d-flex flex-column gap-1 text-primary">
                        <h4 class="mb-0 text-start fw-bold text-primary text-uppercase">
                            {{ (request('filter') && request('filter') == 'top-vendors' ? translate('top_Stores') : translate('all_Stores')) }}
                        </h4>
                        <p class="fs-14 fw-semibold mb-0"> {{translate('Find_your_desired_stores_and_shop_your_favourite_products')}}</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <form action="{{ route('vendors') }}" method="get">
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif
                        <div class="input-group">
                            <input type="text" class="form-control rounded-10" value="{{request('shop_name')}}"  placeholder="{{translate('Search_Store')}}" name="shop_name">
                            <div class="input-group-append">
                                <button class="btn btn--primary rounded-10" type="submit"><i class="tio-search"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <section class="col-lg-12">
                <div id="map"></div>
<br />
            </section>
            <!-- prettier-ignore -->
        </div>
        <div class="row">
            <section class="col-lg-12">
                @if(count($vendorsList) > 0)
                    <div class="row mx-n2 __min-h-200px">
                        @foreach ($vendorsList as $vendorItem)
                            @php($current_date = date('Y-m-d'))
                            @php($start_date = date('Y-m-d', strtotime($vendorItem['vacation_start_date'])))
                            @php($end_date = date('Y-m-d', strtotime($vendorItem['vacation_end_date'])))<div class="col-lg-3 col-md-6 col-sm-12 px-2 pb-4 text-center">
                                <a href="{{route('shopView',['id'=>$vendorItem['slug']])}}" class="others-store-card text-capitalize">
                                    <div class="overflow-hidden other-store-banner">
                                        <img class="w-100 h-100 object-cover" alt="" src="{{ getStorageImages(path: $vendorItem->banner_full_url, type: 'shop-banner') }}">
                                    </div>
                                    <div class="name-area">
                                        <div class="position-relative">
                                            <div class="overflow-hidden other-store-logo rounded-full">
                                                <img class="rounded-full" alt="{{ translate('store') }}"
                                                     src="{{ getStorageImages(path: $vendorItem->image_full_url, type: 'shop') }}">
                                            </div>

                                            @if($vendorItem['temporary_close'])
                                                <span class="temporary-closed position-absolute text-center rounded-full p-2">
                                                    <span>{{translate('Temporary_OFF')}}</span>
                                                </span>
                                            @elseif(($vendorItem['vacation_status'] && ($current_date >= $vendorItem['vacation_start_date']) && ($current_date <= $vendorItem['vacation_end_date'])))
                                                <span class="temporary-closed position-absolute text-center rounded-full p-2">
                                                    <span>{{translate('closed_now')}}</span>
                                                </span>
                                            @endif
                                        </div>
                                        <div class="info pt-2">
                                            <h5 class="text-start">{{ $vendorItem['name'] }}</h5>
                                            <div class="d-flex align-items-center">
                                                <h6 class="web-text-primary">{{number_format($vendorItem['average_rating'],1)}}</h6>
                                                <i class="tio-star text-star mx-1"></i>
                                                <small>{{ translate('rating') }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="info-area">
                                        <div class="info-item">
                                            <h6 class="web-text-primary">{{$vendorItem['review_count'] < 1000 ? $vendorItem['review_count'] : number_format($vendorItem['review_count']/1000 , 1).'K'}}</h6>
                                            <span>{{ translate('reviews') }}</span>
                                        </div>
                                        <div class="info-item">
                                            <h6 class="web-text-primary">{{$vendorItem['products_count'] < 1000 ? $vendorItem['products_count'] : number_format($vendorItem['products_count']/1000 , 1).'K'}}</h6>
                                            <span>{{ translate('products') }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="row mx-n2">
                        <div class="col-md-12">
                            <div class="text-center">
                                {{ $vendorsList->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mb-5 text-center text-muted">
                        <div class="d-flex justify-content-center my-2">
                            <img alt="" src="{{ theme_asset(path: 'public/assets/front-end/img/media/seller.svg') }}">
                        </div>
                        <h4 class="text-muted">{{ translate('vendor_not_available') }}</h4>
                        <p>{{ translate('Sorry_no_data_found_related_to_your_search') }}</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection


@push('script')

<script>(g=>{var h,a,k,p="The Google Maps JavaScript API",c="google",l="importLibrary",q="__ib__",m=document,b=window;b=b[c]||(b[c]={});var d=b.maps||(b.maps={}),r=new Set,e=new URLSearchParams,u=()=>h||(h=new Promise(async(f,n)=>{await (a=m.createElement("script"));e.set("libraries",[...r]+"");for(k in g)e.set(k.replace(/[A-Z]/g,t=>"_"+t[0].toLowerCase()),g[k]);e.set("callback",c+".maps."+q);a.src=`https://maps.${c}apis.com/maps/api/js?`+e;d[q]=f;a.onerror=()=>h=n(Error(p+" could not load."));a.nonce=m.querySelector("script[nonce]")?.nonce||"";m.head.append(a)}));d[l]?console.warn(p+" only loads once. Ignoring:",g):d[l]=(f,...n)=>r.add(f)&&u().then(()=>d[l](f,...n))})
    ({key: "AIzaSyCi13kIXghPduvQuzRIneh9WVBZ61W3-T8", v: "weekly"});</script>
    <script>
        let map;

async function initMap() {
  // The location of Uluru
  var sellers = [];
  
  // Request needed libraries.
  @if(count($vendorsList) > 0)
  // The marker, positioned at Uluru
  let a;
    @foreach ($vendorsList as $seller)
        @if($seller['longitude'] )
        
            a = {name: '{{$seller['name']}}',
            address: '{{$seller['address']}}',
            slug: '{{$seller['slug']}}',

                position:{
                        lng: {{$seller['longitude']}},
                        lat: {{$seller['latitude']}}
                    }
            };
            sellers.push(a);
        @endif
    @endforeach
  @endif
  
  //@ts-ignore
  const { Map ,InfoWindow } = await google.maps.importLibrary("maps");
  const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");

  // The map, centered at Uluru
  map = new Map(document.getElementById("map"), {
    zoom: 4,
    center: sellers[0].position,
    mapId: "DEMO_MAP_ID",
    zoomControl: true, 
    mapTypeControl: true, 
  });
  let marker={};
  const infoWindow = new InfoWindow(); // Create a single InfoWindow outside the loop

sellers.forEach((seller) => {
    const position = { lat: seller.position.lat, lng: seller.position.lng };
    
    const marker = new AdvancedMarkerElement({
        map: map,
        position: position,
        title: seller.name
    });

    marker.addListener("click", () => {
        infoWindow.setContent(`
            <div style="padding: 10px; font-family: Arial, sans-serif;">
                <h3 style="margin: 0; color: #333;">${seller.name}</h3>
                <p style="margin: 5px 0 0;"><strong>Address:</strong> ${seller.address}</p>
                <a href="shop/${seller.slug}" target="_blank" style="
                display: inline-block;
                margin-top: 10px;
                padding: 8px 12px;
                background-color: #4CAF50;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                font-size: 14px;
                transition: background-color 0.3s;
            " onmouseover="this.style.backgroundColor='#45a049'" 
              onmouseout="this.style.backgroundColor='#4CAF50'">
                Visit Shop
            </a>
            </div>
        `);
        infoWindow.setPosition(position); // Correctly set the position of the InfoWindow
        infoWindow.open(map);
    });
});
}

initMap();
    </script>

@endpush