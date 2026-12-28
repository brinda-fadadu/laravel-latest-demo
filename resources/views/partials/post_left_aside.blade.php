<div class="col-lg-2 mt-3 hidden-xs d-lg-block d-md-none d-sm-none d-xs-none">
     <div class="filter-section __customer-sidebar">
                
        <div class="d-flex flex-column gap-4  mt-xs-5">
            <a href="/posts?filter=timeline">Timeline</a>
            <a href="/posts?filter=popular">Popular</a>
            <a href="/posts?filter=following">Following</a>
        </div>


    </div>
    {{-- <div class="profile-aside-overlay d-lg-none"></div>
    <div class="__customer-sidebar user-profile-aside" id="shop-sidebar">
        <div class="d-flex justify-content-end d-lg-none">
            <button class="profile-aside-close-btn btn"><i class="tio-clear fs-5"></i></button>
        </div>
        <div class="filter-container" style="min-height: 500px;">
           
            <div class="filter-section">
                
                <div class="d-flex flex-column gap-4">
                    <a href="/posts?filter=timeline">Timeline</a>
                    <a href="/posts?filter=popular">Popular</a>
                    <a href="/posts?filter=following">Following</a>
                </div>


            </div>
        </div>
    </div> --}}
</div>


 <div class="d-lg-none w-100 search-page-header ">
         <div class="float-left">
            <h5 class=" mb-1 text-capitalize"> {{ translate('posts') }} </h5>
            <span class="clearance-sale-count">{{count($posts)}}</span> {{translate('posts_found')}}
        </div>
        <div style="width:40px" class="float-right">
            <div class="filter-show-btn btn btn--primary py-1 px-2 m-0 ">
                <i class="tio-filter"></i>
            </div>
        </div>
</div>

@include('partials.post_sidebar')