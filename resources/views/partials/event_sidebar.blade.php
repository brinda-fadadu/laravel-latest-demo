<aside class="col-lg-3 hidden-xs col-md-3 col-sm-4 SearchParameters __search-sidebar {{Session::get('direction') === "rtl" ? 'pl-2' : 'pr-2'}}" id="SearchParameters">
    <div class="cz-sidebar __inline-35 p-4 overflow-hidden" id="shop-sidebar">
        <div class="cz-sidebar-header p-0">
            <button class="close ms-auto fs-18-mobile"
                    type="button" data-dismiss="sidebar" aria-label="Close">
                <i class="tio-clear"></i>
            </button>
        </div>
        <div class="pb-0 shop-sidebar-scroll">
            <div class="d-flex gap-3 flex-column">
                <div>
                    <span>Filter Options</span>
                </div>
                <form id="eventFilterForm" action="{{ route('events.index') }}" method="GET">
                    <div class="search-title rtl">
                        <div class="position-relative d-flex align-items-center">
                            <input type="text" name="search" class="form-control show border border-black" placeholder="Search Events" value="{{ request('search') }}">
                            <span class="position-absolute inset-inline-end-10px cursor-pointer"  id="title-search" data-placement="top" title="{{ translate('Search') }}">
                                <img width="16" src="{{theme_asset('assets/img/svg_icon/search-normal.svg')}}" class="dark-support" alt="">
                            </span>
                        </div>
                        <div class="pl-2 pt-2">
                            <input type="radio" name="filter_by" value="all" id="all" class="show" {{ (request('filter_by') == 'all' || request('filter_by') == '') ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}> <label for="all"> All </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="filter_by" value="going" id="going" class="show" {{ request('filter_by') == 'going' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}> <label for="going"> Going </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="filter_by" value="interested" id="interested" class="show" {{ request('filter_by') == 'interested' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}> <label for="interested"> Interested </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="filter_by" value="notinterested" id="not_interested" class="show" {{ request('filter_by') == 'notinterested' ? 'checked' : '' }} {{ auth('customer')->check() ? '' : 'disabled' }}> 
                            <label for="not_interested"> Not Interested </label>
                        </div>
                        <div class="filter-title pt-2">
                            <span>Sort By:</span>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="sort_by" value="nearest_first" id="nearest_first" class="show" {{ request('sort_by') == 'nearest_first' ? 'checked' : '' }}>  <label for="nearest_first"> Nearest First </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="sort_by" value="farthest_first" id="farthest_first" class="show" {{ request('sort_by') == 'farthest_first' ? 'checked' : '' }}> <label for="farthest_first"> Farthest First </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="sort_by" value="soonest_first" id="soonest_first" class="show" {{ request('sort_by') == 'soonest_first' || request('sort_by') == '' ? 'checked' : '' }}> <label for="soonest_first"> Soonest First </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="sort_by" value="most_popular" id="most_popular" class="show" {{ request('sort_by') == 'most_popular' ? 'checked' : '' }}> <label for="most_popular"> Most Popular </label>
                        </div>
                        <div class="pl-2">
                            <input type="radio" name="sort_by" value="highest_attended" id="highest_attended" class="show" {{ request('sort_by') == 'highest_attended' ? 'checked' : '' }}> <label for="highest_attended"> Highest Attended </label>
                        </div>
                        <div>
                            <button type="submit" class="btn bg-black text-white w-100 mt-3">Apply</button>
                        </div>
                    </div>
                </form>
                <div>
                    <form id="eventFilterForm1" action="{{ route('events.index') }}" method="GET">
                        <div  class="filter-options">
                            <input type="hidden" name="filter_by" value="near_current_location">
                            <button id="current-location" class="btn btn--primary rounded-10 w-100 !whitespace-normal" type="submit">
                                <i class="fa fa-location-arrow mr-2"></i>{{ translate('Current Location') }}
                            </button>
                        </div>
                </form>
                </div>
            </div>
        </div>
    </div>
<div class="sidebar-overlay"></div>
</aside>