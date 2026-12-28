<aside
        class=" d-lg-none col-lg-3 hidden-xs col-md-3 col-sm-4 SearchParameters __search-sidebar {{Session::get('direction') === "rtl" ? 'pl-2' : 'pr-2'}}"
        id="SearchParameters">
        <div class="cz-sidebar __inline-35 p-4 overflow-hidden" id="shop-sidebar">
            <div class="cz-sidebar-header p-0">
                <button class="close ms-auto fs-18-mobile"
                        type="button" data-dismiss="sidebar" aria-label="Close">
                    <i class="tio-clear"></i>
                </button>
            </div>
            <div class="pb-0 shop-sidebar-scroll">
                <div class="__customer-sidebar user-profile-aside" >
        <!--<div class="d-flex justify-content-end d-lg-none">
            <button class="profile-aside-close-btn btn"><i class="tio-clear fs-5"></i></button>
        </div>-->
        <div class="filter-container mt-4">
            {{-- <div class="search-box">
                <input type="text" placeholder="Search">
            </div>

            <div class="selected-filter">
                <span>Lorem Ipsum</span>
                <button class="remove-btn">&times;</button>
            </div> --}}
            <div class="filter-section">
                {{-- <div class="filter-title">
                    <span>Filter Options</span>

                </div> --}}

                <div class="d-flex flex-column gap-4  mt-xs-5">
                    <a href="/posts?filter=timeline">Timeline</a>
                    <a href="/posts?filter=popular">Popular</a>
                    <a href="/posts?filter=following">Following</a>
                </div>



            </div>
        </div>
    </div>
            </div>

        </div>
        <div class="sidebar-overlay"></div>
    </aside>